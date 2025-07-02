# Cloud Computing Project 

## QR BASED SURVEY APP

A PHP-based web application that generates and stores QR codes using a Redis backend. Deployed on Kubernetes using Minikube.

## TECHNOLOGIES TO USE FOR THE APP

Database :: REDIS
Image    :: AMAZONLINUX
Programming Language :: PHP

## 📁 Project Structure

cloud-qr/
├── app/                  # Frontend PHP application
│ ├── Dockerfile          # For the frontend
│ ├── creation_page.php   # Creation page
│ ├── voting_page.php     # Voting page
│ ├── result_page.php     # Result page
│ ├── ...                 # css files for all pages
│
├── redis_cont/           # Redis container setup
│ ├── myredis.config      # Redis configuration file
│ ├── Dockerfile          # Dockerfile for Redis
│
├── haproxy/              # HAProxy for load balancing (used in Docker Compose)
│ ├── haproxy.cfg         # HAProxy configuration
│ ├── Dockerfile          # Dockerfile for HAProxy
│
├── k8s_setup/            # Kubernetes deployment files
│ ├── app.yaml            # Deployment and Service for frontend
│ ├── redis.yaml          # Redis Deployment
│ ├── ingress.yaml        # Ingress configuration
│ ├── redis-pvc.yaml      # Persistent Volume Claim for Redis
│ ├── redis-config.yaml   # ConfigMap for Redis configuration


