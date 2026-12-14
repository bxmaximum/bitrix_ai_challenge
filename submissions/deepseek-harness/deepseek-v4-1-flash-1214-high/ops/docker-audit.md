# Ops Audit: docker

- Domain: `deepseek-harness-deepseek-v4-1-docker.5-35-84-237.sslip.io`
- Captured at: `2026-12-15 01:41`

## External HTTP / TLS / Basic Auth checks

```text
HTTP -> HTTPS redirect:
HTTP/1.1 301 Moved Permanently
Server: nginx
Date: Mon, 14 Dec 2026 21:41:09 GMT
Content-Type: text/html
Content-Length: 162
Connection: keep-alive
Location: https://deepseek-harness-deepseek-v4-1-docker.5-35-84-237.sslip.io/


HTTPS without auth (expect 401): 401
HTTPS static robots.txt without auth (expect 401): 401
ACME challenge without auth (expect not 401): 404
HTTPS with Basic Auth (strict TLS, no -k): 200

HTTPS response headers (with Basic Auth):
HTTP/2 200 
content-type: text/html; charset=UTF-8
strict-transport-security: max-age=15552000;
x-robots-tag: noindex, nofollow, noarchive

TLS certificate issuer & dates:
subject=CN=deepseek-harness-deepseek-v4-1-docker.5-35-84-237.sslip.io
issuer=C=US, O=Let's Encrypt, CN=YE2
notBefore=Dec 14 19:48:33 2026 GMT
notAfter=Mar 14 19:48:32 2027 GMT
```

## Server state (sanitized)

```text
=== OS & Kernel ===
Ubuntu 26.04.1 LTS
Linux ujpybsvgwd 7.0.0-48-generic #48-Ubuntu SMP PREEMPT_DYNAMIC Wed Dec  2 13:12:37 UTC 2026 x86_64 GNU/Linux
=== Listening TCP ports ===
Netid State  Recv-Q Send-Q Local Address:Port Peer Address:PortProcess                                                 
udp   UNCONN 0      0         127.0.0.54:53        0.0.0.0:*    users:(("systemd-resolve",pid=494,fd=18))              
udp   UNCONN 0      0      127.0.0.53%lo:53        0.0.0.0:*    users:(("systemd-resolve",pid=494,fd=16))              
udp   UNCONN 0      0          127.0.0.1:323       0.0.0.0:*    users:(("chronyd",pid=1132,fd=4))                      
udp   UNCONN 0      0              [::1]:323          [::]:*    users:(("chronyd",pid=1132,fd=5))                      
tcp   LISTEN 0      4096         0.0.0.0:443       0.0.0.0:*    users:(("docker-proxy",pid=7858,fd=8))                 
tcp   LISTEN 0      4096         0.0.0.0:80        0.0.0.0:*    users:(("docker-proxy",pid=7844,fd=8))                 
tcp   LISTEN 0      4096         0.0.0.0:22        0.0.0.0:*    users:(("sshd",pid=1243,fd=3),("systemd",pid=1,fd=248))
tcp   LISTEN 0      4096   127.0.0.53%lo:53        0.0.0.0:*    users:(("systemd-resolve",pid=494,fd=17))              
tcp   LISTEN 0      4096      127.0.0.54:53        0.0.0.0:*    users:(("systemd-resolve",pid=494,fd=19))              
tcp   LISTEN 0      4096            [::]:443          [::]:*    users:(("docker-proxy",pid=7864,fd=8))                 
tcp   LISTEN 0      4096            [::]:80           [::]:*    users:(("docker-proxy",pid=7849,fd=8))                 
tcp   LISTEN 0      4096            [::]:22           [::]:*    users:(("sshd",pid=1243,fd=4),("systemd",pid=1,fd=254))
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
NAMES          IMAGE                                            STATUS          PORTS
dev_cron       quay.io/bitrix24/php:8.4.28-fpm-v1-alpine        Up 45 minutes   9000/tcp
dev_push_sub   quay.io/bitrix24/push:3.3-v1-alpine              Up 54 minutes   
dev_push_pub   quay.io/bitrix24/push:3.3-v1-alpine              Up 54 minutes   
dev_php        quay.io/bitrix24/php:8.4.28-fpm-v1-alpine        Up 55 minutes   9000/tcp
dev_lego       quay.io/bitrix24/lego:4.35.2-v1-alpine           Up 55 minutes   80/tcp
dev_postgres   postgres:16.16-trixie                            Up 55 minutes   5432/tcp
dev_redis      redis:8.2.13-alpine                              Up 55 minutes   6379/tcp
dev_mysql      quay.io/bitrix24/percona-server:8.4.13-v1-rhel   Up 55 minutes   3306/tcp, 33060/tcp
dev_nginx      quay.io/bitrix24/nginx:1.30.9-v1-alpine          Up 54 minutes   0.0.0.0:80->80/tcp, [::]:80->80/tcp, 0.0.0.0:443->443/tcp, [::]:443->443/tcp
=== Host Cron ===
total 20
drwxr-xr-x   2 root root 4096 Dec 14 20:56 .
drwxr-xr-x 112 root root 4096 Dec 14 21:12 ..
-rw-r--r--   1 root root  102 Nov  5  2025 .placeholder
-rw-r--r--   1 root root  188 Feb 13  2026 e2scrub_all
-rw-r--r--   1 root root  490 Dec 14 20:56 laktochka-docker-ssl
```
