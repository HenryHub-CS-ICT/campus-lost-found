<footer>

    <p>
        Campus Lost & Found System
        &copy; <?php echo date("Y"); ?>
    </p>

</footer>

     </main> <!-- From header --> 
</div> <!-- From header -->

<!-- Image modal -->
<div id="imageModal" class="image-modal">

    <span id="closeModal">&times;</span>

    <img id="modalImage">

</div>

<?php if (!isset($_SESSION["user_id"])) { ?>

    </main>

<?php } ?>

<script src="/campus-lost-found/assets/js/script.js?v=<?php echo time(); ?>"></script>

</body>
</html>