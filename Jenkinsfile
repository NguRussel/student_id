pipeline {
    agent any

    environment {
        IMAGE_NAME = "student-id-app"
        IMAGE_TAG  = "${env.BUILD_NUMBER}"
        REGISTRY   = "" // e.g. "yourdockerhubuser" — leave blank to skip push in local demos
        K8S_NAMESPACE = "sen3244"
    }

    stages {

        stage('Checkout') {
            steps {
                checkout scm
            }
        }

        stage('Lint / Syntax Check') {
            steps {
                sh '''
                    echo "Checking PHP syntax on every .php file..."
                    find . -name "*.php" -print0 | xargs -0 -n1 php -l
                '''
            }
        }

        stage('Unit Tests') {
            steps {
                sh '''
                    echo "Running PHPUnit test suite..."
                    composer install --no-interaction --prefer-dist
                    vendor/bin/phpunit --configuration phpunit.xml --testdox
                '''
            }
        }

        stage('Build Docker Image') {
            steps {
                sh "docker build -t ${IMAGE_NAME}:${IMAGE_TAG} -t ${IMAGE_NAME}:latest ."
            }
        }

        stage('Push Image') {
            when {
                expression { return env.REGISTRY?.trim() }
            }
            steps {
                withCredentials([usernamePassword(credentialsId: 'dockerhub-creds',
                                                   usernameVariable: 'DOCKER_USER',
                                                   passwordVariable: 'DOCKER_PASS')]) {
                    sh '''
                        echo "$DOCKER_PASS" | docker login -u "$DOCKER_USER" --password-stdin
                        docker tag ${IMAGE_NAME}:${IMAGE_TAG} ${REGISTRY}/${IMAGE_NAME}:${IMAGE_TAG}
                        docker push ${REGISTRY}/${IMAGE_NAME}:${IMAGE_TAG}
                    '''
                }
            }
        }

        stage('Deploy to Kubernetes') {
            steps {
                sh '''
                    kubectl apply -f k8s/00-namespace.yaml
                    kubectl apply -f k8s/01-configmap.yaml
                    kubectl apply -f k8s/02-secret.yaml
                    kubectl apply -f k8s/03-mysql-pvc.yaml
                    kubectl apply -f k8s/04-mysql-deployment.yaml
                    kubectl apply -f k8s/05-app-deployment.yaml
                    kubectl apply -f k8s/06-hpa.yaml
                    kubectl -n ${K8S_NAMESPACE} set image deployment/app app=${IMAGE_NAME}:${IMAGE_TAG}
                    kubectl -n ${K8S_NAMESPACE} rollout status deployment/app --timeout=120s
                '''
            }
        }

        stage('Smoke Test') {
            steps {
                sh 'bash tests/smoke_test.sh'
            }
        }
    }

    post {
        success {
            echo "Pipeline succeeded: build #${env.BUILD_NUMBER} deployed."
        }
        failure {
            echo "Pipeline failed — rolling back to previous stable rollout."
            sh "kubectl -n ${K8S_NAMESPACE} rollout undo deployment/app || true"
        }
        always {
            sh 'docker system prune -f || true'
        }
    }
}
