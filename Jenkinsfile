pipeline {
    environment {
        IMAGE_VERSION = sh(script: 'echo $BUILD_NUMBER', returnStdout: true).trim()
        IMAGE_TAG = "repository/up-menu/up-menu-admin:${IMAGE_VERSION}"
        IMAGE_TAG_WS = "repository/up-menu/up-menu-admin-ws:${IMAGE_VERSION}"
    }
    agent any
    stages {
        stage("Build api") {
            steps {
                script {
                    docker.build(env.IMAGE_TAG)
                }
            }
        }
        stage("Push api") {
            steps {
                script {
                    docker.withRegistry('http://194.67.111.197:8123/repository/up-menu/', 'credentials-nexus') {
                        docker.image(env.IMAGE_TAG).push()
                    }
                }
            }
        }
        stage("Build ws") {
            steps {
                script {
                    docker.build(env.IMAGE_TAG_WS, "--file Dockerfile_ws .")
                }
            }
        }
        stage("Push ws") {
            steps {
                script {
                    docker.withRegistry('http://194.67.111.197:8123/repository/up-menu/', 'credentials-nexus') {
                        docker.image(env.IMAGE_TAG_WS).push()
                    }
                }
            }
        }
    }
}
