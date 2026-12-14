"""MiniFASNet ONNX presentation-attack checks with OpenCV DNN.
Model family: minivision-ai/Silent-Face-Anti-Spoofing.
ONNX exports: yakhyo/face-anti-spoofing (licenses in storage/models).
"""
from pathlib import Path
import cv2
import numpy as np

ROOT = Path(__file__).resolve().parent.parent
MODELS = [('minifasnet-v2.onnx', 2.7), ('minifasnet-v1se.onnx', 4.0)]

def crop_context(image, face, requested_scale):
    height, width = image.shape[:2]
    x, y, box_width, box_height = map(float, face[:4])
    scale = min(requested_scale, (width-1)/box_width, (height-1)/box_height)
    crop_width, crop_height = box_width*scale, box_height*scale
    left = min(max(x+box_width/2-crop_width/2, 0), width-1-crop_width)
    top = min(max(y+box_height/2-crop_height/2, 0), height-1-crop_height)
    patch = image[max(0,int(top)):min(height,int(top+crop_height)+1), max(0,int(left)):min(width,int(left+crop_width)+1)]
    if patch.size == 0:
        raise ValueError('Keep your whole face in the camera view.')
    return cv2.resize(patch, (80,80))

def classify(image, face):
    scores=[]
    for name, scale in MODELS:
        path=ROOT/'storage/models'/name
        if not path.is_file():
            raise ValueError('Anti-spoof protection is unavailable. Ask HR to install the required models.')
        model=cv2.dnn.readNetFromONNX(str(path))
        # These exports expect raw BGR 0..255, NCHW. Live is class index 1.
        model.setInput(cv2.dnn.blobFromImage(crop_context(image,face,scale),1.0,(80,80),swapRB=False,crop=False))
        logits=model.forward().reshape(-1).astype(np.float64)
        if logits.size != 3 or not np.isfinite(logits).all():
            raise ValueError('The anti-spoof model returned an invalid result.')
        probabilities=np.exp(logits-logits.max());probabilities/=probabilities.sum()
        scores.append({'live':float(probabilities[1]),'label':int(probabilities.argmax())})
    live=all(score['label']==1 and score['live']>=0.65 for score in scores) and float(np.mean([score['live'] for score in scores]))>=0.8
    return {'live':bool(live),'scores':[score['live'] for score in scores]}

def yaw_measure(face):
    eye_a=np.array(face[4:6],dtype=float);eye_b=np.array(face[6:8],dtype=float)
    if eye_a[0]>eye_b[0]:eye_a,eye_b=eye_b,eye_a
    axis=eye_b-eye_a;distance=float(np.linalg.norm(axis))
    if distance<10:raise ValueError('Move closer and look toward the camera.')
    nose=np.array(face[8:10],dtype=float)
    return float(np.dot(nose-(eye_a+eye_b)/2,axis)/(distance*distance))
