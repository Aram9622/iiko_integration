pipeline {
    environment {
        IMAGE_VERSION = sh(script: 'echo $BUILD_NUMBER', returnStdout: true).trim()
        IMAGE_TAG = "194.67.111.197:8124/repository/up-menu/up-menu-admin:${IMAGE_VERSION}"
        IMAGE_TAG_WS = "194.67.111.197:8124/repository/up-menu/up-menu-admin-ws:${IMAGE_VERSION}"
    }
    agent any
    stages {
        stage("Build api") {
            steps {
                script {
                    docker.withRegistry('http://194.67.111.197:8123/repository/up-menu/', 'credentials-nexus') {
                        def customImage = docker.build("194.67.111.197:8124/repository/up-menu/up-menu-admin:dev")
                        customImage.push(env.IMAGE_VERSION)
                    }
                }
            }
        }
        stage("Build ws") {
            steps {
                script {
                    docker.withRegistry('http://194.67.111.197:8123/repository/up-menu/', 'credentials-nexus') {
                        def customImage = docker.build(env.IMAGE_TAG_WS, "--file Dockerfile_ws .")
                        customImage.push(env.IMAGE_VERSION)
                    }
                }
            }
        }
    }
}
