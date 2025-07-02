## Cloud Computing Project ##

# QR BASED SURVEY APP

A PHP-based web application that generates and stores QR codes using a Redis backend. Deployed on Kubernetes using Minikube.

## 📁 Project Structure

cloud-qr/
│
├── app/ # PHP,CSS and Dockerfile for frontend
│ ├── Dockefile
│ └── creation_page.php
│
├── k8s_setup/ # Kubernetes yaml files
│ ├── app.yaml # Deployment & Service for web app
│ ├── redis.yaml # Deployment, PVC, and Service for Redis
│ └── ingress.yaml # Ingress resource for routing
│ 
├── Dockerfile # For PHP app (myapp-custom)
├── redis.Dockerfile # For Redis customization (redis-custom)
├── README.md
├──  .:.