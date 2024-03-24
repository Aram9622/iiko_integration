#!groovy

stage("Build api") {
    node {
        checkout scm

        docker.withRegistry('http://194.67.111.197:8123/repository/up-menu/', 'credentials-nexus') {
            def customImage = docker.build("194.67.111.197:8123/repository/up-menu/up-menu-admin:dev")
            /* Push the container to the custom Registry */
            customImage.push('dev')
        }
    }
}

stage("Build ws") {
    node {
        checkout scm

        docker.withRegistry('http://194.67.111.197:8123/repository/up-menu/', 'credentials-nexus') {
            def customImage = docker.build("194.67.111.197:8123/repository/up-menu/up-menu-admin-ws:dev", "--file Dockerfile_ws .")
            /* Push the container to the custom Registry */
            customImage.push('dev')
        }
    }
}
