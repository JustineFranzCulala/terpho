import base64, json, subprocess
from pathlib import Path
import cv2, numpy as np
root=Path(__file__).resolve().parent.parent
python=str(root/'storage/runtime/python/python.exe')
def face(image, reference=None):
    ok,encoded=cv2.imencode('.jpg',image)
    data={'image':base64.b64encode(encoded).decode()}
    if reference is not None:data['reference']=reference
    response=subprocess.run([python,str(root/'workers/face_worker.py')],input=json.dumps(data),capture_output=True,text=True,timeout=30)
    return json.loads(response.stdout)
image=cv2.imread(str(root/'storage/models/test-face.jpg'))
first=face(image);assert first['ok'],first
same=face(cv2.convertScaleAbs(image,alpha=0.95,beta=5),first['feature']);assert same['ok'] and same['score']>=0.45,same
wrong=face(image,[-x for x in first['feature']]);assert wrong['ok'] and wrong['score']<0.45,wrong
blank=face(np.zeros((480,640,3),dtype=np.uint8));assert not blank['ok'],blank
multiple=face(np.concatenate([image,image],axis=1));assert not multiple['ok'],multiple
print('PASS: real model extraction, matching perturbed image, mismatching reference, no-face rejection, multiple-face rejection.')
