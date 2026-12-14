# Ops Audit: bitrixenv

- Domain: `deepseek-harness-deepseek-v4-1-bxenv.62-113-96-124.sslip.io`
- Captured at: `2026-12-15 01:41`

## External HTTP / TLS / Basic Auth checks

```text
HTTP -> HTTPS redirect:
HTTP/1.1 301 Moved Permanently
Server: nginx
Date: Mon, 14 Dec 2026 21:41:03 GMT
Content-Type: text/html
Content-Length: 162
Connection: keep-alive
Location: https://deepseek-harness-deepseek-v4-1-bxenv.62-113-96-124.sslip.io/
X-Robots-Tag: noindex, nofollow, noarchive

HTTPS without auth (expect 401): 401
HTTPS static robots.txt without auth (expect 401): 401
ACME challenge without auth (expect not 401): 401
HTTPS with Basic Auth (strict TLS, no -k): 200

HTTPS response headers (with Basic Auth):
HTTP/2 200 
content-type: text/html; charset=UTF-8
x-robots-tag: noindex, nofollow, noarchive

TLS certificate issuer & dates:
subject=CN=deepseek-harness-deepseek-v4-1-bxenv.62-113-96-124.sslip.io
issuer=C=US, O=Let's Encrypt, CN=YE2
notBefore=Dec 14 20:08:17 2026 GMT
notAfter=Mar 14 20:08:16 2027 GMT
```

## Server state (sanitized)

```text
=== OS & Kernel ===
AlmaLinux 9.9 (Chartreuse Bobcat)
Linux server1 5.14.0-741.33.1.el9_9.x86_64 #1 SMP PREEMPT_DYNAMIC Wed Dec 9 09:03:48 EST 2026 x86_64 x86_64 x86_64 GNU/Linux
=== Listening TCP ports ===
Netid State  Recv-Q Send-Q Local Address:Port Peer Address:PortProcess                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            
udp   UNCONN 0      0            0.0.0.0:111       0.0.0.0:*    users:(("rpcbind",pid=607,fd=5),("systemd",pid=1,fd=101))                                                                                                                                                                                                                                                                                                                                                                                                                                         
udp   UNCONN 0      0          127.0.0.1:323       0.0.0.0:*    users:(("chronyd",pid=62039,fd=5))                                                                                                                                                                                                                                                                                                                                                                                                                                                                
udp   UNCONN 0      0               [::]:111          [::]:*    users:(("rpcbind",pid=607,fd=7),("systemd",pid=1,fd=105))                                                                                                                                                                                                                                                                                                                                                                                                                                         
udp   UNCONN 0      0              [::1]:323          [::]:*    users:(("chronyd",pid=62039,fd=6))                                                                                                                                                                                                                                                                                                                                                                                                                                                                
tcp   LISTEN 0      511          0.0.0.0:443       0.0.0.0:*    users:(("nginx",pid=71217,fd=13),("nginx",pid=71216,fd=13),("nginx",pid=71215,fd=13),("nginx",pid=71214,fd=13),("nginx",pid=71213,fd=13),("nginx",pid=71212,fd=13),("nginx",pid=71211,fd=13),("nginx",pid=71210,fd=13),("nginx",pid=70926,fd=13))                                                                                                                                                                                                                                                 
tcp   LISTEN 0      43         127.0.0.1:3306      0.0.0.0:*    users:(("mysqld",pid=71651,fd=16))                                                                                                                                                                                                                                                                                                                                                                                                                                                                
tcp   LISTEN 0      244        127.0.0.1:5432      0.0.0.0:*    users:(("postgres",pid=48348,fd=7))                                                                                                                                                                                                                                                                                                                                                                                                                                                               
tcp   LISTEN 0      4096         0.0.0.0:111       0.0.0.0:*    users:(("rpcbind",pid=607,fd=4),("systemd",pid=1,fd=100))                                                                                                                                                                                                                                                                                                                                                                                                                                         
tcp   LISTEN 0      511          0.0.0.0:80        0.0.0.0:*    users:(("nginx",pid=71217,fd=12),("nginx",pid=71216,fd=12),("nginx",pid=71215,fd=12),("nginx",pid=71214,fd=12),("nginx",pid=71213,fd=12),("nginx",pid=71212,fd=12),("nginx",pid=71211,fd=12),("nginx",pid=71210,fd=12),("nginx",pid=70926,fd=12))                                                                                                                                                                                                                                                 
tcp   LISTEN 0      128          0.0.0.0:22        0.0.0.0:*    users:(("sshd",pid=39706,fd=7))                                                                                                                                                                                                                                                                                                                                                                                                                                                                   
tcp   LISTEN 0      511          0.0.0.0:8894      0.0.0.0:*    users:(("nginx",pid=71217,fd=10),("nginx",pid=71216,fd=10),("nginx",pid=71215,fd=10),("nginx",pid=71214,fd=10),("nginx",pid=71213,fd=10),("nginx",pid=71212,fd=10),("nginx",pid=71211,fd=10),("nginx",pid=71210,fd=10),("nginx",pid=70926,fd=10))                                                                                                                                                                                                                                                 
tcp   LISTEN 0      511          0.0.0.0:8893      0.0.0.0:*    users:(("nginx",pid=71217,fd=9),("nginx",pid=71216,fd=9),("nginx",pid=71215,fd=9),("nginx",pid=71214,fd=9),("nginx",pid=71213,fd=9),("nginx",pid=71212,fd=9),("nginx",pid=71211,fd=9),("nginx",pid=71210,fd=9),("nginx",pid=70926,fd=9))                                                                                                                                                                                                                                                          
tcp   LISTEN 0      511        127.0.0.1:6379      0.0.0.0:*    users:(("redis-server",pid=71435,fd=12))                                                                                                                                                                                                                                                                                                                                                                                                                                                          
tcp   LISTEN 0      511          0.0.0.0:8070      0.0.0.0:*    users:(("nginx",pid=71217,fd=8),("nginx",pid=71216,fd=8),("nginx",pid=71215,fd=8),("nginx",pid=71214,fd=8),("nginx",pid=71213,fd=8),("nginx",pid=71212,fd=8),("nginx",pid=71211,fd=8),("nginx",pid=71210,fd=8),("nginx",pid=70926,fd=8))                                                                                                                                                                                                                                                          
tcp   LISTEN 0      511        127.0.0.1:8888      0.0.0.0:*    users:(("httpd",pid=71368,fd=3),("httpd",pid=71367,fd=3),("httpd",pid=71366,fd=3),("httpd",pid=71365,fd=3),("httpd",pid=71364,fd=3),("httpd",pid=71363,fd=3),("httpd",pid=71362,fd=3),("httpd",pid=71361,fd=3),("httpd",pid=71360,fd=3),("httpd",pid=71359,fd=3),("httpd",pid=71358,fd=3),("httpd",pid=71357,fd=3),("httpd",pid=71356,fd=3),("httpd",pid=71355,fd=3),("httpd",pid=71354,fd=3),("httpd",pid=71353,fd=3),("httpd",pid=71352,fd=3),("httpd",pid=71351,fd=3),("httpd",pid=71350,fd=3))
tcp   LISTEN 0      511        127.0.0.1:8895      0.0.0.0:*    users:(("nginx",pid=71217,fd=11),("nginx",pid=71216,fd=11),("nginx",pid=71215,fd=11),("nginx",pid=71214,fd=11),("nginx",pid=71213,fd=11),("nginx",pid=71212,fd=11),("nginx",pid=71211,fd=11),("nginx",pid=71210,fd=11),("nginx",pid=70926,fd=11))                                                                                                                                                                                                                                                 
tcp   LISTEN 0      244            [::1]:5432         [::]:*    users:(("postgres",pid=48348,fd=6))                                                                                                                                                                                                                                                                                                                                                                                                                                                               
tcp   LISTEN 0      4096            [::]:111          [::]:*    users:(("rpcbind",pid=607,fd=6),("systemd",pid=1,fd=102))                                                                                                                                                                                                                                                                                                                                                                                                                                         
tcp   LISTEN 0      128             [::]:22           [::]:*    users:(("sshd",pid=39706,fd=8))                                                                                                                                                                                                                                                                                                                                                                                                                                                                   
tcp   LISTEN 0      511            [::1]:6379         [::]:*    users:(("redis-server",pid=71435,fd=13))                                                                                                                                                                                                                                                                                                                                                                                                                                                          
=== Firewall ===
public (active)
  target: default
  icmp-block-inversion: no
  interfaces: eth0
  sources: 
  services: http https ssh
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
total 28
drwxr-xr-x.   2 root root  4096 Dec 14 21:10 .
drwxr-xr-x. 122 root root 12288 Dec 14 21:40 ..
-rw-r--r--.   1 root root   128 Apr  9  2026 0hourly
-rw-r--r--    1 root root   254 Dec 14 21:03 bx_network_updater
-rw-r--r--    1 root root   102 Dec 14 21:17 laktochka-bitrix
=== Redis dbsize ===
793
=== Docroot suspicious files ===
```
