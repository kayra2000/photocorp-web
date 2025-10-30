#!/home/dnvjkchvplvx/python3.11/bin/python3
# --------------------------------------------------------------
# 1. FORCE SINGLE-THREADED BLAS / MKL / OMP
# --------------------------------------------------------------
import os
import sys
os.environ["OPENBLAS_NUM_THREADS"]   = "1"
os.environ["MKL_NUM_THREADS"]        = "1"
os.environ["OMP_NUM_THREADS"]        = "1"
os.environ["NUMEXPR_NUM_THREADS"]    = "1"
os.environ["VECLIB_MAXIMUM_THREADS"] = "1"

# --------------------------------------------------------------
# 2. Imports
# --------------------------------------------------------------
import json
import traceback

try:
    import cv2
    import numpy as np
    cv2.setNumThreads(0)
except Exception as e:
    print(json.dumps({
        "error": "Import failed",
        "details": str(e),
        "trace": traceback.format_exc()
    }))
    sys.exit(1)

# --------------------------------------------------------------
# 3. Paths & Haar cascade
# --------------------------------------------------------------
STORAGE_DIR = "/home/dnvjkchvplvx/public_html/photocorpapi.indicorp.org/storage/app/public/event_multiple_images"

HAAR_CASCADE_PATHS = [
    os.path.join(os.path.dirname(cv2.__file__), "data", "haarcascade_frontalface_default.xml"),
    "/home/dnvjkchvplvx/.local/lib/python3.11/site-packages/cv2/data/haarcascade_frontalface_default.xml",
    "/usr/share/opencv4/haarcascades/haarcascade_frontalface_default.xml"
]

def load_face_cascade():
    for p in HAAR_CASCADE_PATHS:
        if os.path.exists(p):
            cascade = cv2.CascadeClassifier(p)
            if not cascade.empty():
                return cascade
    return None

# ADD THE DNN FACE DETECTOR FUNCTION HERE
def load_dnn_face_detector():
    """Load DNN-based face detector for better accuracy"""
    try:
        # Download these files first and place in your script directory:
        # - deploy.prototxt: https://raw.githubusercontent.com/opencv/opencv/master/samples/dnn/face_detector/deploy.prototxt
        # - res10_300x300_ssd_iter_140000.caffemodel: https://raw.githubusercontent.com/opencv/opencv_3rdparty/dnn_samples_face_detector_20180205_fp16/res10_300x300_ssd_iter_140000_fp16.caffemodel
        
        prototxt_paths = [
            "/home/dnvjkchvplvx/public_html/photocorpapi.indicorp.org/deploy.prototxt",
            "/home/dnvjkchvplvx/deploy.prototxt",
            "./deploy.prototxt"
        ]
        
        model_paths = [
            "/home/dnvjkchvplvx/public_html/photocorpapi.indicorp.org/res10_300x300_ssd_iter_140000.caffemodel",
            "/home/dnvjkchvplvx/res10_300x300_ssd_iter_140000.caffemodel",
            "./res10_300x300_ssd_iter_140000.caffemodel"
        ]
        
        prototxt = None
        model = None
        
        for p_path in prototxt_paths:
            if os.path.exists(p_path):
                prototxt = p_path
                break
                
        for m_path in model_paths:
            if os.path.exists(m_path):
                model = m_path
                break
        
        if prototxt and model:
            net = cv2.dnn.readNetFromCaffe(prototxt, model)
            print(f"DEBUG: DNN face detector loaded successfully", file=sys.stderr)
            return net
        else:
            print(f"DEBUG: DNN model files not found, falling back to Haar cascade", file=sys.stderr)
            return None
            
    except Exception as e:
        print(f"DEBUG: Failed to load DNN detector: {str(e)}", file=sys.stderr)
        return None

# Initialize both detectors
face_cascade = load_face_cascade()
dnn_net = load_dnn_face_detector()  # This will be None if files not available

if not face_cascade and not dnn_net:
    print(json.dumps({"error": "No face detector available"}))
    sys.exit(1)

# --------------------------------------------------------------
# 4. Enhanced Face detection for mobile images
# --------------------------------------------------------------
def detect_face(image_path):
    try:
        img = cv2.imread(image_path)
        if img is None:
            return None, f"Cannot read image: {image_path}"
        
        # Get original dimensions
        original_height, original_width = img.shape[:2]
        
        # Resize for mobile optimization - maintain aspect ratio
        max_dimension = 800  # Reduced for mobile processing
        scale = 1.0
        
        if original_height > max_dimension or original_width > max_dimension:
            scale = max_dimension / max(original_height, original_width)
            new_width = int(original_width * scale)
            new_height = int(original_height * scale)
            img = cv2.resize(img, (new_width, new_height), interpolation=cv2.INTER_AREA)
        
        gray = cv2.cvtColor(img, cv2.COLOR_BGR2GRAY)
        
        # Enhanced face detection with multiple attempts
        faces = []
        
        # Try multiple detection parameters for better mobile face detection
        detection_params = [
            # Standard detection
            {"scaleFactor": 1.1, "minNeighbors": 4, "minSize": (30, 30)},
            # More sensitive for smaller faces
            {"scaleFactor": 1.05, "minNeighbors": 3, "minSize": (20, 20)},
            # For larger, clearer faces
            {"scaleFactor": 1.2, "minNeighbors": 5, "minSize": (40, 40)}
        ]
        
        for params in detection_params:
            detected_faces = face_cascade.detectMultiScale(
                gray,
                scaleFactor=params["scaleFactor"],
                minNeighbors=params["minNeighbors"],
                minSize=params["minSize"],
                flags=cv2.CASCADE_SCALE_IMAGE
            )
            
            if len(detected_faces) > 0:
                faces = detected_faces
                break
        
        if len(faces) == 0:
            return None, f"No faces detected in {os.path.basename(image_path)}"
        
        # Select the largest face (usually the main subject)
        faces = sorted(faces, key=lambda rect: rect[2] * rect[3], reverse=True)
        x, y, w, h = faces[0]
        
        # Expand face region slightly for better feature capture
        expand_x = int(w * 0.1)
        expand_y = int(h * 0.1)
        x = max(0, x - expand_x)
        y = max(0, y - expand_y)
        w = min(gray.shape[1] - x, w + 2 * expand_x)
        h = min(gray.shape[0] - y, h + 2 * expand_y)
        
        face = gray[y:y+h, x:x+w]
        
        # Resize to standard size for comparison
        face_resized = cv2.resize(face, (150, 150))  # Increased size for better features
        
        # Apply histogram equalization for better contrast
        face_resized = cv2.equalizeHist(face_resized)
        
        return face_resized, f"Face found: {w}x{h} (original: {original_width}x{original_height})"
        
    except Exception as e:
        return None, f"Error in detect_face: {str(e)}"

# --------------------------------------------------------------
# 5. Enhanced Similarity comparison
# --------------------------------------------------------------
def compare_faces(face1, face2):
    try:
        # Multiple comparison methods for better accuracy
        
        # 1. Normalized pixel difference
        diff_pixel = cv2.absdiff(face1, face2)
        pixel_score = np.mean(diff_pixel)
        
        # 2. Structural Similarity (if available)
        try:
            from skimage.metrics import structural_similarity as ssim
            ssim_score = ssim(face1, face2)
            ssim_adjusted = (1 - ssim_score) * 100
        except:
            ssim_adjusted = pixel_score
        
        # 3. Template matching
        result = cv2.matchTemplate(face1, face2, cv2.TM_CCOEFF_NORMED)
        template_score = 1 - np.max(result)  # Convert to difference score
        
        # Combine scores with weights
        final_score = (pixel_score * 0.4 + ssim_adjusted * 0.4 + template_score * 0.2)
        
        return float(final_score)
        
    except Exception as e:
        print(f"DEBUG: Comparison error: {str(e)}", file=sys.stderr)
        return 100.0  # High score = bad match

# --------------------------------------------------------------
# 6. Image preprocessing for mobile photos
# --------------------------------------------------------------
def preprocess_image(image_path):
    """Preprocess image to handle mobile photo variations"""
    try:
        img = cv2.imread(image_path)
        if img is None:
            return None
        
        # Convert to RGB and apply basic enhancements
        img_rgb = cv2.cvtColor(img, cv2.COLOR_BGR2RGB)
        
        # Simple contrast enhancement
        lab = cv2.cvtColor(img, cv2.COLOR_BGR2LAB)
        l, a, b = cv2.split(lab)
        clahe = cv2.createCLAHE(clipLimit=2.0, tileGridSize=(8,8))
        l = clahe.apply(l)
        lab = cv2.merge([l, a, b])
        enhanced = cv2.cvtColor(lab, cv2.COLOR_LAB2BGR)
        
        return enhanced
    except:
        return cv2.imread(image_path)  # Fallback to original

# --------------------------------------------------------------
# 7. Main function - IMPROVED FOR MOBILE
# --------------------------------------------------------------
def main():
    try:
        if len(sys.argv) < 2:
            print(json.dumps({"error": "No image path provided"}))
            return

        uploaded_path = sys.argv[1]
        if not os.path.isfile(uploaded_path):
            print(json.dumps({"error": "Uploaded image not found", "path": uploaded_path}))
            return

        # Debug info to stderr ONLY
        print(f"DEBUG: Processing uploaded image: {uploaded_path}", file=sys.stderr)
        
        # Preprocess uploaded image
        preprocessed_img = preprocess_image(uploaded_path)
        if preprocessed_img is not None:
            # Save preprocessed version temporarily for face detection
            temp_path = "/tmp/preprocessed_upload.jpg"
            cv2.imwrite(temp_path, preprocessed_img)
            uploaded_face, face_message = detect_face(temp_path)
            try:
                os.remove(temp_path)
            except:
                pass
        else:
            uploaded_face, face_message = detect_face(uploaded_path)
        
        print(f"DEBUG: Uploaded image result: {face_message}", file=sys.stderr)
        
        if uploaded_face is None:
            print(json.dumps({
                "success": False,
                "error": "No face detected in uploaded image",
                "details": face_message,
                "matched_files": []
            }))
            return

        if not os.path.isdir(STORAGE_DIR):
            print(json.dumps({
                "success": False, 
                "error": "Storage directory missing",
                "dir": STORAGE_DIR,
                "matched_files": []
            }))
            return

        # Check what's in storage directory
        valid_ext = ('.jpg', '.jpeg', '.png', '.gif', '.bmp', '.webp')
        storage_files = [f for f in os.listdir(STORAGE_DIR) if f.lower().endswith(valid_ext)]
        print(f"DEBUG: Found {len(storage_files)} image files in storage", file=sys.stderr)
        
        if not storage_files:
            print(json.dumps({
                "success": False,
                "error": "No image files found in storage directory",
                "matched_files": []
            }))
            return

        results = []
        uploaded_name = os.path.basename(uploaded_path)
        files_with_faces = 0
        processed_files = 0

        # Process more files with progress tracking
        max_files_to_process = 50  # Increased limit
        test_files = storage_files[:max_files_to_process] if len(storage_files) > max_files_to_process else storage_files
        
        for fname in test_files:
            if fname == uploaded_name:
                continue
                
            fpath = os.path.join(STORAGE_DIR, fname)
            if not os.path.isfile(fpath):
                continue

            processed_files += 1
            
            # Preprocess stored image
            preprocessed_stored = preprocess_image(fpath)
            if preprocessed_stored is not None:
                temp_stored_path = "/tmp/preprocessed_stored.jpg"
                cv2.imwrite(temp_stored_path, preprocessed_stored)
                stored_face, stored_message = detect_face(temp_stored_path)
                try:
                    os.remove(temp_stored_path)
                except:
                    pass
            else:
                stored_face, stored_message = detect_face(fpath)
            
            print(f"DEBUG: {fname}: {stored_message}", file=sys.stderr)
            
            if stored_face is not None:
                files_with_faces += 1
                score = compare_faces(uploaded_face, stored_face)
                print(f"DEBUG: {fname} comparison score: {score:.2f}", file=sys.stderr)
                
                # Dynamic threshold based on image characteristics
                threshold = 70  # More lenient threshold for mobile images
                
                if score < threshold:
                    similarity_percent = max(0, min(100, 100 - (score * 100 / threshold)))
                    results.append({
                        "filename": fname,
                        "score": round(score, 2),
                        "similarity": round(similarity_percent, 1),
                        "url": f"/storage/event_multiple_images/{fname}"
                    })

        print(f"DEBUG: Processed {processed_files} files, found faces in {files_with_faces} files", file=sys.stderr)
        print(f"DEBUG: Found {len(results)} matches", file=sys.stderr)

        # Return results sorted by similarity (highest first)
        results.sort(key=lambda x: x["score"])
        
        # ONLY PRINT JSON TO STDOUT
        print(json.dumps({
            "success": True,
            "matched_files": results,
            "total_matches": len(results),
            "debug_info": {
                "storage_files_count": len(storage_files),
                "files_processed": processed_files,
                "files_with_faces": files_with_faces,
                "uploaded_face_status": face_message,
                "threshold_used": 70
            }
        }))
        
    except Exception as e:
        error_json = json.dumps({
            "success": False,
            "error": "Processing failed",
            "details": str(e),
            "trace": traceback.format_exc(),
            "matched_files": []
        })
        print(error_json)
        sys.exit(1)

if __name__ == "__main__":
    main()