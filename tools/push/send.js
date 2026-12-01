const webpush = require('web-push');
const [endpoint, p256dh, auth, title, payload, publicKey, privateKey] = process.argv.slice(2);
const parts = String(payload).split('||');
const body = parts[0] || 'Tienes una notificación nueva.';
const url = parts[1] || '/';
webpush.setVapidDetails('mailto:administrador@scci.local', publicKey, privateKey);
webpush.sendNotification(
  { endpoint, keys: { p256dh, auth } },
  JSON.stringify({ title: title, body: body, url: url })
).then(() => console.log('OK')).catch(e => { console.error(String(e).slice(0, 400)); process.exit(1); });
