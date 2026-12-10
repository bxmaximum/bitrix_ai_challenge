# Ops Audit: docker

- Domain: `antigravity-gemini-4-neon-high-docker.5-35-84-237.sslip.io`
- Captured at: `2026-12-08 13:46`

## External HTTP / TLS / Basic Auth checks

```text
HTTP -> HTTPS redirect:
HTTP/1.1 301 Moved Permanently
Server: nginx
Date: Tue, 08 Dec 2026 09:46:29 GMT
Content-Type: text/html
Content-Length: 162
Connection: keep-alive
Location: https://antigravity-gemini-4-neon-high-docker.5-35-84-237.sslip.io/


HTTPS without auth (expect 401): 401
HTTPS static robots.txt without auth (expect 401): 401
ACME challenge without auth (expect not 401): 404
HTTPS with Basic Auth (strict TLS, no -k): 200

HTTPS response headers (with Basic Auth):
HTTP/2 200 
content-type: text/html; charset=UTF-8
x-robots-tag: noindex, nofollow, noarchive
strict-transport-security: max-age=15552000;

TLS certificate issuer & dates:
subject=CN=antigravity-gemini-4-neon-high-docker.5-35-84-237.sslip.io
issuer=C=US, O=Let's Encrypt, CN=YE1
notBefore=Dec  8 08:04:41 2026 GMT
notAfter=Mar  8 08:04:40 2027 GMT
```

## Server state (sanitized)

```text
=== OS & Kernel ===
Ubuntu 26.04.1 LTS
Linux ujpybsvgwd 7.0.0-42-generic #42-Ubuntu SMP PREEMPT_DYNAMIC Thu Oct 15 08:06:44 UTC 2026 x86_64 GNU/Linux
=== Listening TCP ports ===
Netid State  Recv-Q Send-Q Local Address:Port Peer Address:PortProcess                                                  
udp   UNCONN 0      0         127.0.0.54:53        0.0.0.0:*    users:(("systemd-resolve",pid=12132,fd=19))             
udp   UNCONN 0      0      127.0.0.53%lo:53        0.0.0.0:*    users:(("systemd-resolve",pid=12132,fd=17))             
udp   UNCONN 0      0          127.0.0.1:323       0.0.0.0:*    users:(("chronyd",pid=11814,fd=4))                      
udp   UNCONN 0      0              [::1]:323          [::]:*    users:(("chronyd",pid=11814,fd=5))                      
tcp   LISTEN 0      4096         0.0.0.0:80        0.0.0.0:*    users:(("docker-proxy",pid=30835,fd=8))                 
tcp   LISTEN 0      4096         0.0.0.0:22        0.0.0.0:*    users:(("sshd",pid=12135,fd=3),("systemd",pid=1,fd=131))
tcp   LISTEN 0      4096         0.0.0.0:443       0.0.0.0:*    users:(("docker-proxy",pid=30849,fd=8))                 
tcp   LISTEN 0      4096   127.0.0.53%lo:53        0.0.0.0:*    users:(("systemd-resolve",pid=12132,fd=18))             
tcp   LISTEN 0      4096      127.0.0.54:53        0.0.0.0:*    users:(("systemd-resolve",pid=12132,fd=20))             
tcp   LISTEN 0      4096            [::]:80           [::]:*    users:(("docker-proxy",pid=30842,fd=8))                 
tcp   LISTEN 0      4096            [::]:22           [::]:*    users:(("sshd",pid=12135,fd=4),("systemd",pid=1,fd=132))
tcp   LISTEN 0      4096            [::]:443          [::]:*    users:(("docker-proxy",pid=30855,fd=8))                 
=== Firewall ===
Status: active
Logging: on (low)
Default: deny (incoming), allow (outgoing), deny (routed)
New profiles: skip

To                         Action      From
--                         ------      ----
22/tcp                     ALLOW IN    Anywhere                  
80/tcp                     ALLOW IN    Anywhere                  
443/tcp                    ALLOW IN    Anywhere                  
22/tcp (v6)                ALLOW IN    Anywhere (v6)             
80/tcp (v6)                ALLOW IN    Anywhere (v6)             
443/tcp (v6)               ALLOW IN    Anywhere (v6)             

=== Docker Containers ===
NAMES       IMAGE                                            STATUS          PORTS
dev_cron    quay.io/bitrix24/php:8.4.28-fpm-v1-alpine        Up 44 minutes   9000/tcp
dev_php     quay.io/bitrix24/php:8.4.28-fpm-v1-alpine        Up 44 minutes   9000/tcp
dev_lego    quay.io/bitrix24/lego:4.35.2-v1-alpine           Up 44 minutes   80/tcp
dev_redis   redis:8.2.11-alpine                              Up 44 minutes   6379/tcp
dev_mysql   quay.io/bitrix24/percona-server:8.4.13-v1-rhel   Up 44 minutes   3306/tcp, 33060/tcp
dev_nginx   quay.io/bitrix24/nginx:1.30.8-v1-alpine          Up 44 minutes   0.0.0.0:80->80/tcp, [::]:80->80/tcp, 0.0.0.0:443->443/tcp, [::]:443->443/tcp
=== Host Cron ===
total 20
drwxr-xr-x   2 root root 4096 Dec  8 09:03 .
drwxr-xr-x 112 root root 4096 Dec  8 08:58 ..
-rw-r--r--   1 root root  102 Nov  5  2025 .placeholder
-rw-r--r--   1 root root  456 Dec  8 09:03 bxmax-docker-ssl
-rw-r--r--   1 root root  188 Feb 13  2026 e2scrub_all
```
