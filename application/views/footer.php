</div>

<footer class="text-center mt-4 p-3" style="color:#888;">
    <small>© 2025 Avengers CRUD System | Powered by Stark Industries</small>
</footer>

<!-- Sound Effect (BGM Avengers Theme) -->
<audio id="bgm" autoplay loop>
    <source src="https://vgmsite.com/soundtracks/marvel-s-avengers/hndtmsvd/01.%20Avengers%20Theme.mp3" type="audio/mp3">
</audio>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<script>
    // Loading Screen timeout 1.6s
    setTimeout(() => {
        document.getElementById("loadingScreen").style.display = "none";
    }, 1600);

    // Auto Play Music Volume Control
    const bgm = document.getElementById("bgm");
    bgm.volume = 0.25; // 25% volume
</script>

</body>
</html>
