#!groovy

environment {
        IMAGE_VERSION = sh(script: 'echo $BUILD_NUMBER', returnStdout: true).trim()
        IMAGE_TAG = "194.67.111.197:8124/repository/up-menu/up-menu-admin:${IMAGE_VERSION}"
        IMAGE_TAG_WS = "194.67.111.197:8124/repository/up-menu/up-menu-admin-ws:${IMAGE_VERSION}"
    }


stage("Build api") {
    node {
        checkout scm

        docker.withRegistry('http://194.67.111.197:8123/repository/up-menu/', 'credentials-nexus') {
            def customImage = docker.build("${IMAGE_TAG}")
            /* Push the container to the custom Registry */
            customImage.push('dev')
        }
    }
}

stage("Build ws") {
    node {
        checkout scm

        docker.withRegistry('http://194.67.111.197:8123/repository/up-menu/', 'credentials-nexus') {
            def customImage = docker.build("${IMAGE_TAG_WS}", "--file Dockerfile_ws .")
            /* Push the container to the custom Registry */
            customImage.push('dev')
        }
    }
}
