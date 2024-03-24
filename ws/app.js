const express = require('express');
const app = express();
const http = require('http').createServer(app);
const bodyParser = require('body-parser');

app.io = require('socket.io')(http, {
  cors: {
    // TODO: настроить корс
    origin: "*",
  }
});

app.port = process.env.PORT || 65001;

app.use(bodyParser.urlencoded({
  extended: true
}));

app.use(bodyParser.json());

app.io.on('connection', function (socket) {
  console.log('User connected with ID -> ' + socket.id);
});

// Make io accessible to our routers
app.use(function (req, res, next) {
  req.io = app.io;
  next();
});

//Api route
app.use('/api', require('./routes/api'));

//Start server
http.listen(app.port, function () {
  console.log('Server was started on http://localhost:' + app.port);
});
