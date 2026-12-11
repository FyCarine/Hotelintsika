    </main>
    <footer>
        <p class="muted">&copy; <?= date('Y') ?> Hotelintsika</p>
    </footer>
    <script>
document.querySelectorAll('form').forEach(form => {
    form.addEventListener('submit', () => {
        const btn = form.querySelector('button[type="submit"]');
        if (btn) { btn.disabled = true; btn.textContent = 'Envoi...'; }
    });
});
    </script>
</body>
</html>