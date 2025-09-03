#!/home/dnvjkchvplvx/python3.11/bin/python3
import sys, os, json
sys.path.append("/home/dnvjkchvplvx/.local/lib/python3.11/site-packages")

import cv2
import numpy as np

STORAGE_DIR = "/home/dnvjkchvplvx/public_html/photocorpapi.indicorp.org/storage/app/public/event_multiple_images"

def detect_face(image_path):
    haar_path = os.path.join(os.path.dirname(cv2.__file__), "data/haarcascade_frontalface_default.xml")
    face_cascade = cv2.CascadeClassifier(haar_path)
    img = cv2.imread(image_path)
    if img is None:
        return None
    gray = cv2.cvtColor(img, cv2.COLOR_BGR2GRAY)
    faces = face_cascade.detectMultiScale(gray, scaleFactor=1.1, minNeighbors=5)
    if len(faces) == 0:
        return None
    x, y, w, h = faces[0]
    face_img = gray[y:y+h, x:x+w]
    face_img = cv2.resize(face_img, (100, 100))
    return face_img

def compare_faces(uploaded_face, stored_face):
    recognizer = cv2.face.LBPHFaceRecognizer_create()
    # Train recognizer on stored face only
    recognizer.train([stored_face], np.array([0]))
    label, confidence = recognizer.predict(uploaded_face)
    return confidence  # smaller = more similar

def main():
    if len(sys.argv) < 2:
        print(json.dumps({"error": "No uploaded image"}))
        sys.exit(1)

    uploaded_path = sys.argv[1]
    uploaded_face = detect_face(uploaded_path)
    if uploaded_face is None:
        print(json.dumps({"error": "No face detected"}))
        sys.exit(1)

    results = []
    for fname in os.listdir(STORAGE_DIR):
        if not fname.lower().endswith(('.jpg', '.jpeg', '.png')):
            continue
        fpath = os.path.join(STORAGE_DIR, fname)
        stored_face = detect_face(fpath)
        if stored_face is None:
            continue
        confidence = compare_faces(uploaded_face, stored_face)
        results.append({"filename": fname, "confidence": float(confidence)})

    # Sort by similarity (smaller confidence = better match)
    results.sort(key=lambda x: x["confidence"])
    top_matches = results[:5]  # top 5 matches
    print(json.dumps(top_matches))

if __name__ == "__main__":
    main()
