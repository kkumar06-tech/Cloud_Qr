# Cloud Computing Project 

### QR BASED SURVEY APP

A PHP-based survey application that generates survey link and QR for the survey and store the responses for the survey in database. The setup is a part of the private cloud not public cloud.

### TECHNOLOGIES TO USE FOR THE APP

Image    :: AMAZONLINUX <br>
Database :: REDIS <br>
Programming Language :: PHP<br> 
Cloud Technologies :: DOCKER AND KUBERNETES (MINIKUBE) <br>

### 📁 Project Structure

 <pre> 
cloud-qr/ 
├──docker-compose.yml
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
 </pre>


### 🔍 Some points about the Dockerfile building:
🧾 **App Dockerfile(frontend):**<br>
1. Redis-PHP module  cannot be installed in the AMAZONLINUX image directly as it is minimalistic image. In this project the redis is built from the source to get the Redis-PHP module necessary for the app.
2. PHP-FPM is used instead of mod_php due to error while working with mod_php in AMAZONLINUX.
3. Document route is set to to /var/www/html/cloud-qr/app for easy access of the app in browser(short url). 



### 🌐 Accessing the Application

**Using Docker Compose:**<br>
After making the images with docker compose(**recommended to move to the folder containing docker-compose.yml for not specifying the path of Docker-compose.yaml**) and starting the containers using:<br>
 **1. docker-compose build**<br>
 **2. docker-compose up**


The app can be accessed at:<br>
**http://localhost:8080/creation_page.php**

**Using Kubernetes:**<br>
After installing minikube: <br>
**1. minikube start** 

The custom images that are already build using docker-compose can be loaded to the minikube environment using:<br>
**2. docker save myapp-custom:latest -o myapp-custom.tar<br>
3. docker save redis-custom:latest -o redis-custom.tar<br>
4. minikube image load myapp-custom.tar<br>
5. minikube image load redis-custom.tar<br>**


****
*****
**(_OPTIONAL_)**<br>
There is also a second method to build the images directly in minkube environment.
The Images with the required image names for the app setup can be built in minikube environment for easy access using (**recommended to move to the folder containing Dockerfile for images for not specifying the path of images while building**):<br>
 **eval $(minikube docker-env)<br>
 docker build -t myapp-custom .<br>
 docker build -t redis-custom .<br>
 eval $(minikube docker-env -u)<br>**
****
****

After building images apply all the yaml files  present in the folder k8s_setup and start tunnel using:<br>
**6. kubectl apply -f *file_names***    &nbsp;&nbsp;&nbsp;  (_use it for all yaml files by changing the file_name_)<br>
**7. rm *.tar&nbsp;&nbsp;&nbsp;**(Good practice to remove these files for clean file structure after successful setup of pods and services)

**8. minikube tunnel**

This line(specifying the host) must be added to /etc/hosts (in windows or other os )for it to work outside container:<br>
**127.0.0.1 &nbsp;&nbsp;  myapp.local** <br>

The app can be accessed at:<br>
**http://myapp.local/creation_page.php**

## 🧑‍💻Author

**Keshav Kumar**  
[Email](mailto:keshav.keshav.kumar@hof-university.de)
