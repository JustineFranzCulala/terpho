param([switch]$IncludeTestImages)
$ErrorActionPreference = 'Stop'
$projectRoot = Split-Path -Parent $PSScriptRoot
$runtimeRoot = Join-Path $projectRoot 'storage/runtime'
$modelRoot = Join-Path $projectRoot 'storage/models'
New-Item -ItemType Directory -Force $runtimeRoot,$modelRoot | Out-Null
Set-Content -Encoding ascii (Join-Path $projectRoot 'storage/.htaccess') 'Require all denied'
$downloads = @(
    @{ Url='https://www.python.org/ftp/python/3.12.10/python-3.12.10-embed-amd64.zip'; File=(Join-Path $runtimeRoot 'python.zip'); Hash='4ACBED6DD1C744B0376E3B1CF57CE906F9DC9E95E68824584C8099A63025A3C3' },
    @{ Url='https://media.githubusercontent.com/media/opencv/opencv_zoo/main/models/face_detection_yunet/face_detection_yunet_2023mar.onnx'; File=(Join-Path $modelRoot 'yunet.onnx'); Hash='8F2383E4DD3CFBB4553EA8718107FC0423210DC964F9F4280604804ED2552FA4' },
    @{ Url='https://media.githubusercontent.com/media/opencv/opencv_zoo/main/models/face_recognition_sface/face_recognition_sface_2021dec.onnx'; File=(Join-Path $modelRoot 'sface.onnx'); Hash='0BA9FBFA01B5270C96627C4EF784DA859931E02F04419C829E83484087C34E79' },
    @{ Url='https://github.com/yakhyo/face-anti-spoofing/releases/download/weights/MiniFASNetV2.onnx'; File=(Join-Path $modelRoot 'minifasnet-v2.onnx'); Hash='B32929ADC2D9C34B9486F8C4C7BC97C1B69BC0EA9BEFEFC380E4FAAE4E463907' },
    @{ Url='https://github.com/yakhyo/face-anti-spoofing/releases/download/weights/MiniFASNetV1SE.onnx'; File=(Join-Path $modelRoot 'minifasnet-v1se.onnx'); Hash='EBAB7F90C7833FBCCD46D3A555410E78D969DB5438E169B6524BE444862B3676' }
)
foreach($download in $downloads){
    if(!(Test-Path -LiteralPath $download.File)){ Invoke-WebRequest -Uri $download.Url -OutFile $download.File -UseBasicParsing }
    if((Get-FileHash -LiteralPath $download.File -Algorithm SHA256).Hash -ne $download.Hash){throw "Checksum mismatch: $($download.File)"}
}
$pythonRoot=Join-Path $runtimeRoot 'python'
if(!(Test-Path -LiteralPath (Join-Path $pythonRoot 'python.exe'))){ Expand-Archive -LiteralPath (Join-Path $runtimeRoot 'python.zip') -DestinationPath $pythonRoot }
@('python312.zip','.','Lib/site-packages','import site') | Set-Content -Encoding ascii (Join-Path $pythonRoot 'python312._pth')
$pythonExe=Join-Path $pythonRoot 'python.exe'
& $pythonExe -m pip --version
if($LASTEXITCODE -ne 0){
    Invoke-WebRequest -Uri 'https://bootstrap.pypa.io/get-pip.py' -OutFile (Join-Path $runtimeRoot 'get-pip.py') -UseBasicParsing
    & $pythonExe (Join-Path $runtimeRoot 'get-pip.py')
    if($LASTEXITCODE -ne 0){throw 'pip installation failed'}
}
& $pythonExe -m pip install -r (Join-Path $projectRoot 'workers/requirements.txt')
if($LASTEXITCODE -ne 0){throw 'OpenCV dependency installation failed'}
Invoke-WebRequest -Uri 'https://raw.githubusercontent.com/opencv/opencv_zoo/main/models/face_detection_yunet/LICENSE' -OutFile (Join-Path $modelRoot 'YUNET-LICENSE.txt') -UseBasicParsing
Invoke-WebRequest -Uri 'https://raw.githubusercontent.com/opencv/opencv_zoo/main/models/face_recognition_sface/LICENSE' -OutFile (Join-Path $modelRoot 'SFACE-LICENSE.txt') -UseBasicParsing
Invoke-WebRequest -Uri 'https://raw.githubusercontent.com/minivision-ai/Silent-Face-Anti-Spoofing/master/LICENSE' -OutFile (Join-Path $modelRoot 'MINIFASNET-LICENSE.txt') -UseBasicParsing
Invoke-WebRequest -Uri 'https://raw.githubusercontent.com/yakhyo/face-anti-spoofing/main/LICENSE' -OutFile (Join-Path $modelRoot 'MINIFASNET-ONNX-LICENSE.txt') -UseBasicParsing
Write-Output 'Local face recognition runtime ready.'
if($IncludeTestImages){
    $sampleRoot=Join-Path $projectRoot 'storage/spoof-tests'
    New-Item -ItemType Directory -Force $sampleRoot | Out-Null
    foreach($name in 'image_F1.jpg','image_F2.jpg','image_T1.jpg'){
        Invoke-WebRequest -Uri ('https://raw.githubusercontent.com/minivision-ai/Silent-Face-Anti-Spoofing/master/images/sample/'+$name) -OutFile (Join-Path $sampleRoot $name) -UseBasicParsing
    }
}
