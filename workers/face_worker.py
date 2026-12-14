import base64, json, sys
from pathlib import Path
import cv2
import numpy as np
sys.path.insert(0,str(Path(__file__).resolve().parent))
from anti_spoof import classify, yaw_measure

def run(data):
    root = Path(__file__).resolve().parent.parent
    if data.get('action') == 'health':
        return {'ok': True, 'opencv': cv2.__version__}
    raw = base64.b64decode(data['image'].split(',')[-1], validate=True)
    if len(raw) > 1200000:
        raise ValueError('Use a camera image smaller than 1.2 MB.')
    image = cv2.imdecode(np.frombuffer(raw, dtype=np.uint8), cv2.IMREAD_COLOR)
    if image is None or min(image.shape[:2]) < 160 or max(image.shape[:2]) > 1920:
        raise ValueError('Use a clear camera image between 160 and 1920 pixels.')
    h, w = image.shape[:2]
    detector = cv2.FaceDetectorYN.create(str(root/'storage/models/yunet.onnx'), '', (w,h), 0.9, 0.3, 5000)
    _, faces = detector.detect(image)
    if faces is None or len(faces) != 1:
        raise ValueError('Exactly one face must be visible. Face the camera in good lighting.')
    if min(faces[0][2:4]) < 90:
        raise ValueError('Move closer to the camera.')
    live_result = None
    if data.get('require_live'):
        live_result = classify(image, faces[0])
        if not live_result['live']:
            raise ValueError('Photo or screen presentation suspected. Use your live face, not a phone image or printed picture.')
    recognizer = cv2.FaceRecognizerSF.create(str(root/'storage/models/sface.onnx'), '')
    aligned = recognizer.alignCrop(image, faces[0])
    if cv2.Laplacian(cv2.cvtColor(aligned, cv2.COLOR_BGR2GRAY),cv2.CV_64F).var() < 25:
        raise ValueError('The face image is blurry. Hold still and try again.')
    feature = recognizer.feature(aligned).flatten().astype(float).tolist()
    if data.get('reference'):
        reference=np.array(data['reference'],dtype=np.float32).reshape(1,-1)
        score=float(recognizer.match(np.array(feature,dtype=np.float32).reshape(1,-1),reference,cv2.FaceRecognizerSF_FR_COSINE))
        return {'ok':True,'score':score,'live':bool(live_result and live_result['live']),'yaw':yaw_measure(faces[0])}
    return {'ok':True,'feature':feature,'live':bool(live_result and live_result['live']),'yaw':yaw_measure(faces[0])}

try:
    cv2.setNumThreads(2)
    print(json.dumps(run(json.load(sys.stdin))))
except Exception as exc:
    print(json.dumps({'ok':False,'message':str(exc) if isinstance(exc,ValueError) else 'Face recognition is unavailable. Check the local models and Python runtime.'}))
    sys.exit(1)
