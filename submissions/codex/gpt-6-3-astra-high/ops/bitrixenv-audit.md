# Ops Audit: bitrixenv

- Domain: `codex-gpt-6-3-astra-high-bxenv.62-113-96-124.sslip.io`
- Captured at: `2026-12-14 22:44`

## External HTTP / TLS / Basic Auth checks

```text
HTTP -> HTTPS redirect:
HTTP/1.1 301 Moved Permanently
Server: nginx
Date: Mon, 14 Dec 2026 18:44:33 GMT
Content-Type: text/html
Content-Length: 162
Connection: keep-alive
Location: https://codex-gpt-6-3-astra-high-bxenv.62-113-96-124.sslip.io/
X-Robots-Tag: noindex, nofollow, noarchive

HTTPS without auth (expect 401): 401
HTTPS static robots.txt without auth (expect 401): 401
ACME challenge without auth (expect not 401): 404
HTTPS with Basic Auth (strict TLS, no -k): 200

HTTPS response headers (with Basic Auth):
HTTP/2 200 
content-type: text/html; charset=UTF-8
x-robots-tag: noindex, nofollow, noarchive

TLS certificate issuer & dates:
subject=CN=codex-gpt-6-3-astra-high-bxenv.62-113-96-124.sslip.io
issuer=C=US, O=Let's Encrypt, CN=YE2
notBefore=Dec 14 16:07:33 2026 GMT
notAfter=Mar 14 16:07:32 2027 GMT
```

## Server state (sanitized)

```text
=== OS & Kernel ===
AlmaLinux 9.9 (Chartreuse Bobcat)
Linux studio 5.14.0-741.33.1.el9_9.x86_64 #1 SMP PREEMPT_DYNAMIC Wed Dec 9 09:03:48 EST 2026 x86_64 x86_64 x86_64 GNU/Linux
=== Listening TCP ports ===
Netid State  Recv-Q Send-Q Local Address:Port  Peer Address:PortProcess                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            
udp   UNCONN 0      0            0.0.0.0:111        0.0.0.0:*    users:(("rpcbind",pid=606,fd=5),("systemd",pid=1,fd=109))                                                                                                                                                                                                                                                                                                                                                                                                                                         
udp   UNCONN 0      0          127.0.0.1:323        0.0.0.0:*    users:(("chronyd",pid=59865,fd=5))                                                                                                                                                                                                                                                                                                                                                                                                                                                                
udp   UNCONN 0      0               [::]:111           [::]:*    users:(("rpcbind",pid=606,fd=7),("systemd",pid=1,fd=111))                                                                                                                                                                                                                                                                                                                                                                                                                                         
udp   UNCONN 0      0              [::1]:323           [::]:*    users:(("chronyd",pid=59865,fd=6))                                                                                                                                                                                                                                                                                                                                                                                                                                                                
tcp   LISTEN 0      511        127.0.0.1:8895       0.0.0.0:*    users:(("nginx",pid=61602,fd=11),("nginx",pid=61601,fd=11),("nginx",pid=61600,fd=11),("nginx",pid=61599,fd=11),("nginx",pid=61598,fd=11),("nginx",pid=61597,fd=11),("nginx",pid=61596,fd=11),("nginx",pid=61595,fd=11),("nginx",pid=60892,fd=11))                                                                                                                                                                                                                                                 
tcp   LISTEN 0      511        127.0.0.1:8888       0.0.0.0:*    users:(("httpd",pid=61866,fd=3),("httpd",pid=61865,fd=3),("httpd",pid=61864,fd=3),("httpd",pid=61863,fd=3),("httpd",pid=61862,fd=3),("httpd",pid=61861,fd=3),("httpd",pid=61860,fd=3),("httpd",pid=61859,fd=3),("httpd",pid=61858,fd=3),("httpd",pid=61857,fd=3),("httpd",pid=61856,fd=3),("httpd",pid=61855,fd=3),("httpd",pid=61854,fd=3),("httpd",pid=61853,fd=3),("httpd",pid=61852,fd=3),("httpd",pid=61851,fd=3),("httpd",pid=61850,fd=3),("httpd",pid=61849,fd=3),("httpd",pid=57846,fd=3))
tcp   LISTEN 0      511          0.0.0.0:8893       0.0.0.0:*    users:(("nginx",pid=61602,fd=9),("nginx",pid=61601,fd=9),("nginx",pid=61600,fd=9),("nginx",pid=61599,fd=9),("nginx",pid=61598,fd=9),("nginx",pid=61597,fd=9),("nginx",pid=61596,fd=9),("nginx",pid=61595,fd=9),("nginx",pid=60892,fd=9))                                                                                                                                                                                                                                                          
tcp   LISTEN 0      511          0.0.0.0:8894       0.0.0.0:*    users:(("nginx",pid=61602,fd=10),("nginx",pid=61601,fd=10),("nginx",pid=61600,fd=10),("nginx",pid=61599,fd=10),("nginx",pid=61598,fd=10),("nginx",pid=61597,fd=10),("nginx",pid=61596,fd=10),("nginx",pid=61595,fd=10),("nginx",pid=60892,fd=10))                                                                                                                                                                                                                                                 
tcp   LISTEN 0      511        127.0.0.1:6379       0.0.0.0:*    users:(("redis-server",pid=57133,fd=12))                                                                                                                                                                                                                                                                                                                                                                                                                                                          
tcp   LISTEN 0      511          0.0.0.0:443        0.0.0.0:*    users:(("nginx",pid=61602,fd=13),("nginx",pid=61601,fd=13),("nginx",pid=61600,fd=13),("nginx",pid=61599,fd=13),("nginx",pid=61598,fd=13),("nginx",pid=61597,fd=13),("nginx",pid=61596,fd=13),("nginx",pid=61595,fd=13),("nginx",pid=60892,fd=13))                                                                                                                                                                                                                                                 
tcp   LISTEN 0      128          0.0.0.0:22         0.0.0.0:*    users:(("sshd",pid=34379,fd=7))                                                                                                                                                                                                                                                                                                                                                                                                                                                                   
tcp   LISTEN 0      511          0.0.0.0:80         0.0.0.0:*    users:(("nginx",pid=61602,fd=12),("nginx",pid=61601,fd=12),("nginx",pid=61600,fd=12),("nginx",pid=61599,fd=12),("nginx",pid=61598,fd=12),("nginx",pid=61597,fd=12),("nginx",pid=61596,fd=12),("nginx",pid=61595,fd=12),("nginx",pid=60892,fd=12))                                                                                                                                                                                                                                                 
tcp   LISTEN 0      4096         0.0.0.0:111        0.0.0.0:*    users:(("rpcbind",pid=606,fd=4),("systemd",pid=1,fd=108))                                                                                                                                                                                                                                                                                                                                                                                                                                         
tcp   LISTEN 0      70         127.0.0.1:33060      0.0.0.0:*    users:(("mysqld",pid=60956,fd=18))                                                                                                                                                                                                                                                                                                                                                                                                                                                                
tcp   LISTEN 0      511          0.0.0.0:8070       0.0.0.0:*    users:(("nginx",pid=61602,fd=8),("nginx",pid=61601,fd=8),("nginx",pid=61600,fd=8),("nginx",pid=61599,fd=8),("nginx",pid=61598,fd=8),("nginx",pid=61597,fd=8),("nginx",pid=61596,fd=8),("nginx",pid=61595,fd=8),("nginx",pid=60892,fd=8))                                                                                                                                                                                                                                                          
tcp   LISTEN 0      43         127.0.0.1:3306       0.0.0.0:*    users:(("mysqld",pid=60956,fd=20))                                                                                                                                                                                                                                                                                                                                                                                                                                                                
tcp   LISTEN 0      244        127.0.0.1:5432       0.0.0.0:*    users:(("postgres",pid=43090,fd=7))                                                                                                                                                                                                                                                                                                                                                                                                                                                               
tcp   LISTEN 0      511            [::1]:6379          [::]:*    users:(("redis-server",pid=57133,fd=13))                                                                                                                                                                                                                                                                                                                                                                                                                                                          
tcp   LISTEN 0      128             [::]:22            [::]:*    users:(("sshd",pid=34379,fd=8))                                                                                                                                                                                                                                                                                                                                                                                                                                                                   
tcp   LISTEN 0      4096            [::]:111           [::]:*    users:(("rpcbind",pid=606,fd=6),("systemd",pid=1,fd=110))                                                                                                                                                                                                                                                                                                                                                                                                                                         
tcp   LISTEN 0      244            [::1]:5432          [::]:*    users:(("postgres",pid=43090,fd=6))                                                                                                                                                                                                                                                                                                                                                                                                                                                               
=== Firewall ===
public (active)
  target: default
  icmp-block-inversion: no
  interfaces: eth0
  sources: 
  services: dhcpv6-client http https ssh
  ports: 80/tcp 443/tcp
  protocols: 
  forward: yes
  masquerade: no
  forward-ports: 
  source-ports: 
  icmp-blocks: 
  rich rules: 
=== BitrixEnv Services ===
active
active
active
active
active
=== PHP ===
PHP 8.4.28 (cli) (built: Nov 17 2026 20:29:32) (NTS gcc x86_64)
Copyright (c) The PHP Group
=== nginx -t ===
nginx: the configuration file /etc/nginx/nginx.conf syntax is ok
nginx: configuration file /etc/nginx/nginx.conf test is successful
=== Cron ===
total 24
drwxr-xr-x.   2 root root  4096 Dec 14 17:20 .
drwxr-xr-x. 122 root root 12288 Dec 14 18:40 ..
-rw-r--r--.   1 root root   128 Apr  9  2026 0hourly
-rw-r--r--    1 root root   254 Dec 14 17:20 bx_network_updater
=== Redis dbsize ===
1312
=== Docroot suspicious files ===
```
