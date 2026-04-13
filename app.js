const express = require('express');
const path = require('path');
const fs = require('fs');
const multer = require('multer');
const { body, validationResult } = require('express-validator');

const app = express();
const PORT = process.env.PORT || 3000;

// Ensure uploads folder exists
const uploadsDir = path.join(__dirname, 'uploads');
if (!fs.existsSync(uploadsDir)) {
  fs.mkdirSync(uploadsDir, { recursive: true });
}

// Multer storage config
const storage = multer.diskStorage({
  destination: function (req, file, cb) {
    cb(null, uploadsDir);
  },
  filename: function (req, file, cb) {
    const uniqueSuffix = Date.now() + '-' + Math.round(Math.random() * 1E9);
    cb(null, uniqueSuffix + '-' + file.originalname);
  }
});
const upload = multer({ storage });

// View engine and static
app.set('views', path.join(__dirname, 'views'));
app.set('view engine', 'ejs');
app.use(express.static(path.join(__dirname, 'public')));
app.use(express.urlencoded({ extended: true })); // form parsing

// Routes
app.get('/', (req, res) => {
  res.render('index', { errors: [], data: {} });
});

app.post('/submit',
  upload.single('attachment'),
  // validation chain
  [
    body('name').trim().notEmpty().withMessage('Name is required'),
    body('email').trim().isEmail().withMessage('Valid email is required'),
    body('message').trim().isLength({ min: 5 }).withMessage('Message must be at least 5 characters')
  ],
  (req, res) => {
    const errors = validationResult(req);
    const data = {
      name: req.body.name || '',
      email: req.body.email || '',
      message: req.body.message || ''
    };

    if (!errors.isEmpty()) {
      // If a file was uploaded but validation failed, remove the file
      if (req.file && req.file.path) {
        fs.unlink(req.file.path, (err) => { /* ignore */ });
      }
      return res.status(400).render('index', { errors: errors.array(), data });
    }

    // Success - render result
    const fileInfo = req.file ? { originalname: req.file.originalname, path: path.relative(__dirname, req.file.path), size: req.file.size } : null;
    res.render('result', { data, file: fileInfo });
  }
);

// Simple health endpoint
app.get('/health', (req, res) => res.json({ status: 'ok' }));

app.listen(PORT, () => {
  console.log(`Express form app listening on http://localhost:${PORT}`);
});
