let express = require('express');
let router = express.Router();

/* GET home page. */
router.post('/socket-io/emit', function (req, res, next) {
    try {
        if (req.hasOwnProperty('io') && req.body.hasOwnProperty('sid')) {
            console.log(req.body);
            req.io.sockets.emit(req.body.sid, req.body);
        }
    } catch (e) {
        return res.json({success: false, error: e.toString()});
    }

    return res.json({success: true});
});


module.exports = router;
