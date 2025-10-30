#!/usr/bin/env python3
import warnings
import sys
import os

# Suppress ALL warnings (especially pkg_resources deprecation)
warnings.filterwarnings("ignore")

# Optional: Redirect stderr to null (if you still get output)
sys.stderr = open(os.devnull, 'w')

# Now import face_recognition
import json
import face_recognition
import pickle
import cv2
import numpy as np

# Directory where all event images are stored
STORAGE_DIR = r"C:\xampp\htdocs\LaravelPhotoCorpAPI\storage\app\public\event_multiple_images"
# STORAGE_DIR = "/home/dnvjkchvplvx/public_html/photocorpapi.indicorp.org/storage/app/public/event_multiple_images"

CACHE_FILE = os.path.join(STORAGE_DIR, "encodings_cache.pkl")

def build_cache():
    """Build face encoding cache for all images in STORAGE_DIR"""
    known_encodings = {}
    
    if not os.path.exists(STORAGE_DIR):
        return known_encodings

    for fname in os.listdir(STORAGE_DIR):
        if not fname.lower().endswith(('.jpg', '.jpeg', '.png', '.bmp', '.webp')):
            continue

        fpath = os.path.join(STORAGE_DIR, fname)
        if not os.path.isfile(fpath):
            continue

        try:
            # Load image using face_recognition
            img = face_recognition.load_image_file(fpath)
            
            # Check if image is valid
            if img is None or img.size == 0:
                continue

            # Resize if too large (faster encoding)
            if img.shape[1] > 800:
                scale = 800 / img.shape[1]
                new_dim = (800, int(img.shape[0] * scale))
                img = cv2.resize(img, new_dim)

            # Try multiple detection models for better accuracy
            # First try with default model
            encodings = face_recognition.face_encodings(img, num_jitters=1, model='large')
            
            # If no faces found, try with smaller model
            if not encodings:
                encodings = face_recognition.face_encodings(img, num_jitters=1, model='small')
            
            # If still no faces, try with different parameters
            if not encodings:
                # Try detecting faces first with different model
                face_locations = face_recognition.face_locations(img, model='hog')
                if face_locations:
                    encodings = face_recognition.face_encodings(img, face_locations, num_jitters=1)

            if encodings:
                known_encodings[fname] = encodings

        except Exception as e:
            # Log the error but continue processing
            continue

    # Save cache with error handling
    try:
        os.makedirs(os.path.dirname(CACHE_FILE), exist_ok=True)
        with open(CACHE_FILE, "wb") as f:
            pickle.dump(known_encodings, f)
    except Exception:
        pass  # Continue even if cache save fails

    return known_encodings

def load_cache():
    """Load cache if exists, else build it"""
    try:
        if os.path.exists(CACHE_FILE):
            with open(CACHE_FILE, "rb") as f:
                cache = pickle.load(f)
                # Validate cache is not empty
                if cache:
                    return cache
    except Exception:
        pass
    
    return build_cache()

def is_cache_outdated():
    """Check if cache needs rebuilding"""
    if not os.path.exists(CACHE_FILE):
        return True
    
    try:
        cache_time = os.path.getmtime(CACHE_FILE)
        dir_time = os.path.getmtime(STORAGE_DIR)
        return dir_time > cache_time
    except Exception:
        return True

def main():
    try:
        if len(sys.argv) < 2:
               print(json.dumps({"error": "No face detected..."}))
        sys.exit(1)

        uploaded_image_path = sys.argv[1]

        if not os.path.exists(uploaded_image_path):
            print(json.dumps({"error": f"Uploaded image not found: {uploaded_image_path}"}))
            sys.exit(1)

        if not os.path.exists(STORAGE_DIR):
            print(json.dumps({"error": f"Storage directory not found: {STORAGE_DIR}"}))
            sys.exit(1)

        # Load uploaded image with error handling
        try:
            input_img = face_recognition.load_image_file(uploaded_image_path)
            
            # Validate image was loaded properly
            if input_img is None or input_img.size == 0:
                print(json.dumps({"error": "Failed to load uploaded image - file may be corrupted"}))
                sys.exit(1)
                
        except Exception as e:
            print(json.dumps({"error": f"Failed to load uploaded image: {str(e)}"}))
            sys.exit(1)

        # Resize input image if too large
        original_shape = input_img.shape
        if input_img.shape[1] > 800:
            scale = 800 / input_img.shape[1]
            new_dim = (800, int(input_img.shape[0] * scale))
            input_img = cv2.resize(input_img, new_dim)

        # Try multiple methods to detect faces in uploaded image
        input_encodings = []
        
        # Method 1: Default detection with large model
        try:
            input_encodings = face_recognition.face_encodings(input_img, num_jitters=1, model='large')
        except Exception:
            pass
        
        # Method 2: If no faces found, try small model
        if not input_encodings:
            try:
                input_encodings = face_recognition.face_encodings(input_img, num_jitters=1, model='small')
            except Exception:
                pass
        
        # Method 3: Try with explicit face location detection
        if not input_encodings:
            try:
                # First detect face locations
                face_locations = face_recognition.face_locations(input_img, model='hog')
                if face_locations:
                    input_encodings = face_recognition.face_encodings(input_img, face_locations, num_jitters=1)
                else:
                    # Try CNN model for face detection
                    face_locations = face_recognition.face_locations(input_img, model='cnn')
                    if face_locations:
                        input_encodings = face_recognition.face_encodings(input_img, face_locations, num_jitters=1)
            except Exception:
                pass
        
        # Method 4: Try with different image preprocessing
        if not input_encodings:
            try:
                # Convert to grayscale and back to RGB
                gray = cv2.cvtColor(input_img, cv2.COLOR_RGB2GRAY)
                input_img_processed = cv2.cvtColor(gray, cv2.COLOR_GRAY2RGB)
                input_encodings = face_recognition.face_encodings(input_img_processed, num_jitters=1)
            except Exception:
                pass

        if len(input_encodings) == 0:
            print(json.dumps({
                "error": "No face detected in uploaded image. Please ensure the image contains a clear, front-facing photo of a person with good lighting."
            }))
            sys.exit(1)

        input_encoding = input_encodings[0]

        # Rebuild cache if outdated
        if is_cache_outdated():
            known_encodings = build_cache()
        else:
            known_encodings = load_cache()

        if not known_encodings:
            print(json.dumps({
                "error": "No faces found in stored images. Please ensure the storage directory contains images with detectable faces."
            }))
            sys.exit(1)

        similar_images = []
        uploaded_filename = os.path.basename(uploaded_image_path)

        for fname, encodings in known_encodings.items():
            # Skip the uploaded image itself if it exists in storage
            if fname == uploaded_filename:
                continue
                
            for encoding in encodings:
                try:
                    distance = face_recognition.face_distance([input_encoding], encoding)[0]
                    
                    # Adjustable threshold - you can modify this value
                    # Lower values = more strict matching
                    # Higher values = more lenient matching
                    threshold = 0.6
                    
                    if distance < threshold:
                        similar_images.append({
                            "filename": fname,
                            "distance": round(float(distance), 3)
                        })
                        break  # Stop after first match in this file
                        
                except Exception:
                    continue

              # Sort by closeness (smallest distance = best match)
        similar_images.sort(key=lambda x: x["distance"])

        # Return top matches
        result = [img["filename"] for img in similar_images[:20]]
        
        # ONLY print valid JSON, nothing else
        print(json.dumps(result))
        sys.exit(0)  # Clean exit

if __name__ == "__main__":
    main()