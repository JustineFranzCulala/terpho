import json, smtplib, ssl, sys
from email.message import EmailMessage
try:
    data=json.load(sys.stdin)
    config=data['config']
    message=EmailMessage()
    message['From']=config['sender']
    message['To']=data['recipient']
    message['Subject']=data['subject']
    message['Message-ID']=data['message_id']
    message.set_content('Please open the HTML version of this email to view your Terpho HRIS message.')
    message.add_alternative(data['body'],subtype='html')
    context=ssl.create_default_context()
    if config.get('encryption','starttls')=='ssl':
        server=smtplib.SMTP_SSL(config['host'],int(config.get('port',465)),timeout=25,context=context)
    else:
        server=smtplib.SMTP(config['host'],int(config.get('port',587)),timeout=25)
        server.ehlo();server.starttls(context=context);server.ehlo()
    with server:
        if config.get('username'):server.login(config['username'],config['password'])
        server.send_message(message)
    print(json.dumps({'ok':True}))
except Exception as error:
    message='SMTP delivery failed: '+str(error).strip()
    print(json.dumps({'ok':False,'message':message[:1000]}))
    sys.exit(1)
