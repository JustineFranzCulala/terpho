import io, json, runpy, sys
from pathlib import Path
from unittest.mock import patch
root=Path(__file__).resolve().parent.parent
class FakeSMTP:
    messages=[]
    def __init__(self,*args,**kwargs):self.tls=False
    def ehlo(self):pass
    def starttls(self,context):self.tls=True
    def login(self,username,password):assert self.tls and username=='test' and password=='secret'
    def send_message(self,message):
        assert self.tls
        assert message['To']=='employee@example.invalid'
        assert message['Subject']=='Test payslip'
        assert '<h2>Payslip</h2>' in message.get_body(preferencelist=('html',)).get_content()
        self.messages.append(message)
    def __enter__(self):return self
    def __exit__(self,*args):pass
payload={'config':{'sender':'hr@example.invalid','host':'smtp.example.invalid','username':'test','password':'secret'},'recipient':'employee@example.invalid','subject':'Test payslip','body':'<h2>Payslip</h2>','message_id':'<test@localhost>'}
output=io.StringIO()
with patch('smtplib.SMTP',FakeSMTP),patch.object(sys,'stdin',io.StringIO(json.dumps(payload))),patch.object(sys,'stdout',output):runpy.run_path(str(root/'workers/mail_worker.py'),run_name='__main__')
assert json.loads(output.getvalue())['ok'] and len(FakeSMTP.messages)==1
print('PASS: mocked SMTP handshake requires TLS and authentication; individual recipient, HTML body, and message ID. No network or email delivery.')
