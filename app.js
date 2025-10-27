app.post('/login', (req, res) => {
  const { email, password } = req.body;
  if (email && password) {
    res.redirect('/dashboard');
  } else {
    res.redirect('/login');
  }
});

app.post('/signup', (req, res) => {
  const { fullname, email, password } = req.body;
  if (fullname && email && password) {
    res.redirect('/dashboard');
  } else {
    res.redirect('/signup');
  }
});
