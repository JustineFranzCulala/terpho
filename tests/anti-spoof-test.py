import sys
from pathlib import Path
import cv2
root=Path(__file__).resolve().parent.parent
sys.path.insert(0,str(root/'workers'))
from anti_spoof import classify
cv2.setNumThreads(2)
expected={'image_F1.jpg':False,'image_F2.jpg':False,'image_T1.jpg':True}
for name,live in expected.items():
    image=cv2.imread(str(root/'storage/spoof-tests'/name));assert image is not None,name
    h,w=image.shape[:2]
    detector=cv2.FaceDetectorYN.create(str(root/'storage/models/yunet.onnx'),'',(w,h),0.9,0.3,5000)
    _,faces=detector.detect(image);assert faces is not None and len(faces)==1,name
    result=classify(image,faces[0]);assert result['live']==live,(name,result)
    print(name,'PASS',result)
print('PASS: two upstream spoof presentations rejected and one live sample accepted. This is not a field accuracy measurement.')
