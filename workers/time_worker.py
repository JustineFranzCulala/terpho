import datetime, email.utils, json, ssl, sys, time, urllib.request
context=ssl.create_default_context()
for source in ['https://www.google.com/generate_204','https://www.microsoft.com/']:
    try:
        started=time.monotonic()
        request=urllib.request.Request(source,headers={'Cache-Control':'no-cache','User-Agent':'Terpho-HRIS-Time/1.0'})
        with urllib.request.urlopen(request,context=context,timeout=3) as response:
            age=int(response.headers.get('Age','0'))
            if age>5:continue
            stamp=email.utils.parsedate_to_datetime(response.headers['Date']).timestamp()
            elapsed=time.monotonic()-started
            if elapsed>4:continue
            print(json.dumps({'ok':True,'epoch':stamp+elapsed/2,'source':source}));sys.exit(0)
    except Exception:pass
print(json.dumps({'ok':False,'message':'Internet time is unavailable. Check the server connection and try again.'}));sys.exit(1)
