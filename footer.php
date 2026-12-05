<footer class="site-footer mt-5 pt-5 pb-3">
    <div class="container">
        <div class="row g-4">
            <div class="col-md-5">
                <h5 class="fw-bold"><?php echo htmlspecialchars($conf['titre']); ?></h5>
                <p class="mb-1">
                    <?php echo date('d/m/Y', strtotime($conf['date_debut'])); ?> - <?php echo date('d/m/Y', strtotime($conf['date_fin'])); ?>
                </p>
                <p><?php echo htmlspecialchars($conf['lieu'] ?? ''); ?></p>
            </div>
            <div class="col-md-4">
                <h6 class="text-uppercase">Contact</h6>
                <p class="mb-1"><?php echo htmlspecialchars($conf['email'] ?? ''); ?></p>
                <p><?php echo htmlspecialchars($conf['telephone'] ?? ''); ?></p>
            </div>
            <div class="col-md-3">
                <h6 class="text-uppercase">Follow us</h6>
                <a href="<?php echo htmlspecialchars($conf['facebook'] ?? ''); ?>" target="_blank" class="btn btn-outline-light btn-sm mb-1">Facebook</a>
                <a href="<?php echo htmlspecialchars($conf['linkedin'] ?? ''); ?>" target="_blank" class="btn btn-outline-light btn-sm mb-1">LinkedIn</a>
                <a href="<?php echo htmlspecialchars($conf['instagram'] ?? ''); ?>" target="_blank" class="btn btn-outline-light btn-sm mb-1">Instagram</a>
            </div>
        </div>
        <hr>
        <div class="d-flex justify-content-between flex-wrap small">
            <span>Web Development mini-project - University of Constantine 2</span>
            <a href="admin/login.php" class="link-light">Organizer space</a>
        </div>
    </div>
</footer>

<script src="js/jquery.min.js"></script>
<script src="js/bootstrap.bundle.min.js"></script>
<script src="js/home.js?v=5"></script>
<script src="js/faq.js?v=5"></script>
<script src="js/contact.js?v=5"></script>
<script src="js/register.js?v=5"></script>
</body>
</html>