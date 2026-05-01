#!/usr/bin/env python3
# --------------------------------------------------------------
# 1. FORCE SINGLE-THREADED BLAS / MKL / OMP
# --------------------------------------------------------------
import os
import sys
import json
import traceback
import argparse
import face_recognition

os.environ["OPENBLAS_NUM_THREADS"]   = "1"
os.environ["MKL_NUM_THREADS"]        = "1"
os.environ["OMP_NUM_THREADS"]        = "1"
os.environ["NUMEXPR_NUM_THREADS"]    = "1"
os.environ["VECLIB_MAXIMUM_THREADS"] = "1"

# --------------------------------------------------------------
# 2. Imports
# --------------------------------------------------------------
try:
    import cv2
    import numpy as np
    cv2.setNumThreads(0)
except Exception as e:
    print(json.dumps({
        "success": False,
        "error": "Import failed",
        "details": str(e),
        "trace": traceback.format_exc()
    }))
    sys.exit(1)

# --------------------------------------------------------------
# 3. Helpers for paths
# --------------------------------------------------------------
def get_resource_path(filename):
    """Get absolute path to resource, works for dev and for PyInstaller"""
    try:
        # PyInstaller creates a temp folder and stores path in _MEIPASS
        base_path = sys._MEIPASS
    except Exception:
        base_path = os.path.dirname(os.path.abspath(__file__))
    
    # Try in current dir, in 'models' subdir, and in project root
    paths = [
        os.path.join(base_path, filename),
        os.path.join(base_path, 'models', filename),
        os.path.join(os.path.dirname(base_path), filename),
    ]
    
    for p in paths:
        if os.path.exists(p):
            return p
    return None

# --------------------------------------------------------------
# 4. Face Detectors
# --------------------------------------------------------------
def load_face_cascade():
    # Try standard OpenCV location first
    cv2_data = os.path.join(os.path.dirname(cv2.__file__), "data")
    paths = [
        os.path.join(cv2_data, "haarcascade_frontalface_default.xml"),
        get_resource_path("haarcascade_frontalface_default.xml"),
        "haarcascade_frontalface_default.xml"
    ]
    
    for p in paths:
        if p and os.path.exists(p):
            cascade = cv2.CascadeClassifier(p)
            if not cascade.empty():
                print(f"DEBUG: Loaded Haar cascade from {p}", file=sys.stderr)
                return cascade
    return None

def load_dnn_face_detector():
    """Load DNN-based face detector for better accuracy"""
    try:
        prototxt = get_resource_path("deploy.prototxt")
        model = get_resource_path("res10_300x300_ssd_iter_140000.caffemodel")
        
        if prototxt and model:
            net = cv2.dnn.readNetFromCaffe(prototxt, model)
            print(f"DEBUG: DNN face detector loaded successfully", file=sys.stderr)
            return net
    except Exception as e:
        print(f"DEBUG: Failed to load DNN detector: {str(e)}", file=sys.stderr)
    return None

# Initialize detectors
face_cascade = load_face_cascade()
dnn_net = load_dnn_face_detector()

# --------------------------------------------------------------
# 5. Face detection (Hybrid HOG + DNN Fallback)
# --------------------------------------------------------------
def detect_faces_dnn(img):
    """Fallback detector using OpenCV DNN for small/distant faces"""
    if dnn_net is None:
        return []
    try:
        (h, w) = img.shape[:2]
        # Preprocess for DNN
        blob = cv2.dnn.blobFromImage(cv2.resize(img, (300, 300)), 1.0, (300, 300), (104.0, 177.0, 123.0))
        dnn_net.setInput(blob)
        detections = dnn_net.forward()
        
        face_locations = []
        for i in range(0, detections.shape[2]):
            confidence = detections[0, 0, i, 2]
            if confidence > 0.4: # Low threshold for group photos
                box = detections[0, 0, i, 3:7] * np.array([w, h, w, h])
                (startX, startY, endX, endY) = box.astype("int")
                
                # Ensure box is within image
                startX, startY = max(0, startX), max(0, startY)
                endX, endY = min(w, endX), min(h, endY)
                
                if endX > startX and endY > startY:
                    # Convert to dlib format (top, right, bottom, left)
                    face_locations.append((startY, endX, endY, startX))
        return face_locations
    except Exception as e:
        print(f"DEBUG: DNN Error: {str(e)}", file=sys.stderr)
        return []

def detect_faces(image_path, upsample=2, is_upload=False):
    try:
        # Load the image file
        img = face_recognition.load_image_file(image_path)
        
        # Primary detection: HOG
        face_locations = face_recognition.face_locations(img, number_of_times_to_upsample=upsample, model="hog")
        
        # Fallback detection: DNN (better for small faces)
        if not face_locations:
            face_locations = detect_faces_dnn(img)
            if face_locations:
                print(f"DEBUG: Found {len(face_locations)} faces using DNN fallback in {os.path.basename(image_path)}", file=sys.stderr)

        if len(face_locations) == 0:
            return [], "No face detected"

        # Limit to top 50 faces for large group photos
        if len(face_locations) > 50:
            face_locations = face_locations[:50]
            
        # Get encodings
        jitters = 10 if is_upload else 1
        face_encodings = face_recognition.face_encodings(img, face_locations, num_jitters=jitters)

        return face_encodings, f"{len(face_encodings)} faces detected"

    except Exception as e:
        print(f"DEBUG: Error in detect_faces for {image_path}: {str(e)}", file=sys.stderr)
        return [], f"Error in detect_faces: {str(e)}"

# --------------------------------------------------------------
# 6. Similarity comparison
# --------------------------------------------------------------
def get_max_similarity(uploaded_encodings, stored_encodings):
    try:
        max_sim = 0.0
        for s_enc in stored_encodings:
            distances = face_recognition.face_distance(uploaded_encodings, s_enc)
            if len(distances) > 0:
                best_dist = min(distances)
                sim = max(0, min(100, 100 - (best_dist * 100)))
                if sim > max_sim:
                    max_sim = sim
        return max_sim
    except Exception as e:
        return 0.0

# --------------------------------------------------------------
# 7. Main logic
# --------------------------------------------------------------
def main():
    parser = argparse.ArgumentParser(description='Face Recognition for PhotoCorp')
    parser.add_argument('uploaded_image', help='Path to the uploaded image')
    parser.add_argument('storage_dir', help='Directory containing event images')
    parser.add_argument('--files', help='Optional comma-separated list of filenames to check')
    
    args = parser.parse_args()
    
    try:
        uploaded_path = args.uploaded_image
        storage_dir = args.storage_dir
        
        if not os.path.isfile(uploaded_path):
            print(json.dumps({"success": False, "error": f"Uploaded image not found: {uploaded_path}"}))
            return

        # Detect faces in upload
        uploaded_encodings, face_message = detect_faces(uploaded_path, upsample=2, is_upload=True)
        
        if not uploaded_encodings:
            print(json.dumps({
                "success": False,
                "error": "No faces detected in uploaded image",
                "details": face_message
            }))
            return

        print(f"DEBUG: Processing upload: {face_message}", file=sys.stderr)

        # Get files to check
        files_to_check = None
        if args.files:
            files_raw = args.files.strip('"\'')
            files_to_check = [f.strip() for f in files_raw.split(',') if f.strip()]

        # Find matching images
        results = find_matching_image(uploaded_encodings, storage_dir, files_to_check, uploaded_path)

        print(json.dumps({
            "success": True,
            "matched_files": results,
            "total_matches": len(results),
            "debug_info": {
                "uploaded_faces_count": len(uploaded_encodings),
                "files_checked": len(results) if results else 0,
                "threshold_used": 28
            }
        }))

    except Exception as e:
        print(json.dumps({"success": False, "error": str(e), "trace": traceback.format_exc()}))
        sys.exit(1)

def find_matching_image(uploaded_encodings, storage_dir, files_to_check=None, uploaded_path=None):
    try:
        valid_ext = ('.jpg', '.jpeg', '.png', '.webp')
        results = []
        file_names = files_to_check if files_to_check else os.listdir(storage_dir)
        uploaded_basename = os.path.basename(uploaded_path) if uploaded_path else None

        for file_name in file_names:
            if not file_name.lower().endswith(valid_ext) or (uploaded_basename and file_name == uploaded_basename):
                continue

            file_path = os.path.join(storage_dir, file_name)
            if not os.path.exists(file_path):
                file_path = os.path.join(storage_dir, os.path.basename(file_name))
                if not os.path.exists(file_path):
                    continue

            # Detect faces in gallery image
            stored_encodings, status = detect_faces(file_path, upsample=1, is_upload=False)
            
            if stored_encodings:
                similarity = get_max_similarity(uploaded_encodings, stored_encodings)
                print(f"DEBUG: Scanned {file_name} - found {len(stored_encodings)} faces, max similarity: {similarity}", file=sys.stderr)
                
                # Match threshold: 28% (0.72 distance) - very inclusive for group photos
                if similarity >= 28: 
                    results.append({
                        "filename": os.path.basename(file_name),
                        "similarity": round(similarity, 2),
                        "url_basename": os.path.basename(file_name)
                    })
            else:
                print(f"DEBUG: Scanned {file_name} - no faces detected", file=sys.stderr)

        results.sort(key=lambda x: x['similarity'], reverse=True)
        return results

    except Exception as e:
        print(f"DEBUG: Loop Error: {str(e)}", file=sys.stderr)
        return []

if __name__ == "__main__":
    main()