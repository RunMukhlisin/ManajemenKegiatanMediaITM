<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login & Register</title>

    <link rel="stylesheet" href="<?= base_url('assets/css/auth.css') ?>">
</head>
<body>

<!-- Background Elements -->
<div class="bg-orb bg-orb-1"></div>
<div class="bg-orb bg-orb-2"></div>
<div class="bg-orb bg-orb-3"></div>
<div class="floating-shape shape-1"></div>
<div class="floating-shape shape-2"></div>
<div class="floating-shape shape-3"></div>

<div class="container">
    <?php $this->load->view('auth/login'); ?>
    <?php $this->load->view('auth/register'); ?>
</div>

<<script>
    const baseUrl = "<?= base_url(); ?>";
</script>
<script src="<?= base_url('assets/js/auth.js') ?>"></script>
</body>
</html>
