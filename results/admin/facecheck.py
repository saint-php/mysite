import cv2
import sys
import os

def check_face(image_path):
    # ------------------------------------
    # 1. Verify image exists
    # ------------------------------------
    if not os.path.exists(image_path):
        return "FAIL|Image file not found"

    img = cv2.imread(image_path)

    if img is None:
        return "FAIL|Image unreadable"

    # Convert to gray
    gray = cv2.cvtColor(img, cv2.COLOR_BGR2GRAY)

    # ------------------------------------
    # 2. Load face detector
    # ------------------------------------
    cascade_path = cv2.data.haarcascades + "haarcascade_frontalface_default.xml"

    if not os.path.exists(cascade_path):
        return "FAIL|Face detector not found on system"

    face_cascade = cv2.CascadeClassifier(cascade_path)

    # ------------------------------------
    # 3. Detect faces
    # ------------------------------------
    faces = face_cascade.detectMultiScale(
        gray,
        scaleFactor=1.15,
        minNeighbors=6,
        minSize=(80, 80)
    )

    if len(faces) == 0:
        return "FAIL|No human face detected"

    if len(faces) > 1:
        return "FAIL|Multiple faces detected—upload a single passport photo"

    # ------------------------------------
    # 4. Clarity / Blurriness Check
    # ------------------------------------
    blur_score = cv2.Laplacian(gray, cv2.CV_64F).var()

    if blur_score < 100:
        return "FAIL|Image is blurry. Upload a clear passport photo."

    # ------------------------------------
    # 5. Return Final VALID Result
    # ------------------------------------
    return "PASS|Valid passport photograph"


if __name__ == "__main__":
    if len(sys.argv) < 2:
        print("FAIL|No image path provided")
        sys.exit(0)

    path = sys.argv[1].strip()
    result = check_face(path)

    print(result)
