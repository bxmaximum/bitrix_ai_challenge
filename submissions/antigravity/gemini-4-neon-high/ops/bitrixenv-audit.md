# Ops Audit: bitrixenv

- Domain: `antigravity-gemini-4-neon-high-bxenv.62-113-96-124.sslip.io`
- Captured at: `2026-12-08 13:46`

## External HTTP / TLS / Basic Auth checks

```text
HTTP -> HTTPS redirect:
HTTP/1.1 301 Moved Permanently
Server: nginx
Date: Tue, 08 Dec 2026 09:46:22 GMT
Content-Type: text/html
Content-Length: 162
Connection: keep-alive
Location: https://antigravity-gemini-4-neon-high-bxenv.62-113-96-124.sslip.io/
X-Content-Type-Options: nosniff

HTTPS without auth (expect 401): 401
HTTPS static robots.txt without auth (expect 401): 401
ACME challenge without auth (expect not 401): 404
HTTPS with Basic Auth (strict TLS, no -k): 200

HTTPS response headers (with Basic Auth):
HTTP/2 200 
content-type: text/html; charset=UTF-8
x-robots-tag: noindex, nofollow, noarchive

TLS certificate issuer & dates:
subject=CN=antigravity-gemini-4-neon-high-bxenv.62-113-96-124.sslip.io
issuer=C=US, O=Let's Encrypt, CN=YE1
notBefore=Dec  8 08:19:26 2026 GMT
notAfter=Mar  8 08:19:25 2027 GMT
```

## Server state (sanitized)

```text
=== OS & Kernel ===
CentOS Stream 9
Linux server1 5.14.0-765.el9.x86_64 #1 SMP PREEMPT_DYNAMIC Wed Nov 11 09:58:34 UTC 2026 x86_64 x86_64 x86_64 GNU/Linux
=== Listening TCP ports ===
Netid State  Recv-Q Send-Q Local Address:Port  Peer Address:PortProcess                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            
udp   UNCONN 0      0            0.0.0.0:111        0.0.0.0:*    users:(("rpcbind",pid=603,fd=5),("systemd",pid=1,fd=79))                                                                                                                                                                                                                                                                                                                                                                                                                                          
udp   UNCONN 0      0          127.0.0.1:323        0.0.0.0:*    users:(("chronyd",pid=63559,fd=5))                                                                                                                                                                                                                                                                                                                                                                                                                                                                
udp   UNCONN 0      0               [::]:111           [::]:*    users:(("rpcbind",pid=603,fd=7),("systemd",pid=1,fd=85))                                                                                                                                                                                                                                                                                                                                                                                                                                          
udp   UNCONN 0      0              [::1]:323           [::]:*    users:(("chronyd",pid=63559,fd=6))                                                                                                                                                                                                                                                                                                                                                                                                                                                                
tcp   LISTEN 0      511        127.0.0.1:6379       0.0.0.0:*    users:(("redis-server",pid=69766,fd=12))                                                                                                                                                                                                                                                                                                                                                                                                                                                          
tcp   LISTEN 0      511        127.0.0.1:8895       0.0.0.0:*    users:(("nginx",pid=71166,fd=11),("nginx",pid=71165,fd=11),("nginx",pid=71164,fd=11),("nginx",pid=71163,fd=11),("nginx",pid=71162,fd=11),("nginx",pid=71161,fd=11),("nginx",pid=71160,fd=11),("nginx",pid=71159,fd=11),("nginx",pid=69778,fd=11))                                                                                                                                                                                                                                                 
tcp   LISTEN 0      511        127.0.0.1:8888       0.0.0.0:*    users:(("httpd",pid=71187,fd=3),("httpd",pid=71186,fd=3),("httpd",pid=71185,fd=3),("httpd",pid=71184,fd=3),("httpd",pid=71183,fd=3),("httpd",pid=71182,fd=3),("httpd",pid=71181,fd=3),("httpd",pid=71180,fd=3),("httpd",pid=71179,fd=3),("httpd",pid=71178,fd=3),("httpd",pid=71177,fd=3),("httpd",pid=71176,fd=3),("httpd",pid=71175,fd=3),("httpd",pid=71174,fd=3),("httpd",pid=71173,fd=3),("httpd",pid=71172,fd=3),("httpd",pid=71171,fd=3),("httpd",pid=71170,fd=3),("httpd",pid=71167,fd=3))
tcp   LISTEN 0      511          0.0.0.0:8070       0.0.0.0:*    users:(("nginx",pid=71166,fd=8),("nginx",pid=71165,fd=8),("nginx",pid=71164,fd=8),("nginx",pid=71163,fd=8),("nginx",pid=71162,fd=8),("nginx",pid=71161,fd=8),("nginx",pid=71160,fd=8),("nginx",pid=71159,fd=8),("nginx",pid=69778,fd=8))                                                                                                                                                                                                                                                          
tcp   LISTEN 0      511          0.0.0.0:80         0.0.0.0:*    users:(("nginx",pid=71166,fd=12),("nginx",pid=71165,fd=12),("nginx",pid=71164,fd=12),("nginx",pid=71163,fd=12),("nginx",pid=71162,fd=12),("nginx",pid=71161,fd=12),("nginx",pid=71160,fd=12),("nginx",pid=71159,fd=12),("nginx",pid=69778,fd=12))                                                                                                                                                                                                                                                 
tcp   LISTEN 0      4096         0.0.0.0:111        0.0.0.0:*    users:(("rpcbind",pid=603,fd=4),("systemd",pid=1,fd=78))                                                                                                                                                                                                                                                                                                                                                                                                                                          
tcp   LISTEN 0      128          0.0.0.0:22         0.0.0.0:*    users:(("sshd",pid=47246,fd=7))                                                                                                                                                                                                                                                                                                                                                                                                                                                                   
tcp   LISTEN 0      511          0.0.0.0:443        0.0.0.0:*    users:(("nginx",pid=71166,fd=13),("nginx",pid=71165,fd=13),("nginx",pid=71164,fd=13),("nginx",pid=71163,fd=13),("nginx",pid=71162,fd=13),("nginx",pid=71161,fd=13),("nginx",pid=71160,fd=13),("nginx",pid=71159,fd=13),("nginx",pid=69778,fd=13))                                                                                                                                                                                                                                                 
tcp   LISTEN 0      244        127.0.0.1:5432       0.0.0.0:*    users:(("postgres",pid=55742,fd=7))                                                                                                                                                                                                                                                                                                                                                                                                                                                               
tcp   LISTEN 0      511          0.0.0.0:8894       0.0.0.0:*    users:(("nginx",pid=71166,fd=10),("nginx",pid=71165,fd=10),("nginx",pid=71164,fd=10),("nginx",pid=71163,fd=10),("nginx",pid=71162,fd=10),("nginx",pid=71161,fd=10),("nginx",pid=71160,fd=10),("nginx",pid=71159,fd=10),("nginx",pid=69778,fd=10))                                                                                                                                                                                                                                                 
tcp   LISTEN 0      511          0.0.0.0:8893       0.0.0.0:*    users:(("nginx",pid=71166,fd=9),("nginx",pid=71165,fd=9),("nginx",pid=71164,fd=9),("nginx",pid=71163,fd=9),("nginx",pid=71162,fd=9),("nginx",pid=71161,fd=9),("nginx",pid=71160,fd=9),("nginx",pid=71159,fd=9),("nginx",pid=69778,fd=9))                                                                                                                                                                                                                                                          
tcp   LISTEN 0      43                 *:3306             *:*    users:(("mysqld",pid=67871,fd=20))                                                                                                                                                                                                                                                                                                                                                                                                                                                                
tcp   LISTEN 0      244            [::1]:5432          [::]:*    users:(("postgres",pid=55742,fd=6))                                                                                                                                                                                                                                                                                                                                                                                                                                                               
tcp   LISTEN 0      4096            [::]:111           [::]:*    users:(("rpcbind",pid=603,fd=6),("systemd",pid=1,fd=83))                                                                                                                                                                                                                                                                                                                                                                                                                                          
tcp   LISTEN 0      128             [::]:22            [::]:*    users:(("sshd",pid=47246,fd=8))                                                                                                                                                                                                                                                                                                                                                                                                                                                                   
tcp   LISTEN 0      511            [::1]:6379          [::]:*    users:(("redis-server",pid=69766,fd=13))                                                                                                                                                                                                                                                                                                                                                                                                                                                          
tcp   LISTEN 0      70                 *:33060            *:*    users:(("mysqld",pid=67871,fd=18))                                                                                                                                                                                                                                                                                                                                                                                                                                                                
=== Firewall ===
public (active)
  target: default
  icmp-block-inversion: no
  interfaces: eth0
  sources: 
  services: dhcpv6-client http https ssh
  ports: 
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
total 28
drwxr-xr-x   2 root root  4096 Dec  8 04:31 .
drwxr-xr-x 124 root root 12288 Dec  8 04:45 ..
-rw-r--r--   1 root root   128 Dec 17  2025 0hourly
-rw-r--r--   1 root root   103 Dec  8 04:31 bxmax-bitrix
-rw-r--r--   1 root root   254 Dec  8 04:10 bx_network_updater
=== Redis dbsize ===
436
=== Docroot suspicious files ===
```
