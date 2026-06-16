    </div> <!-- End container -->

    <!-- Premium Modal -->
    <div id="premium-modal" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); z-index: 2000; align-items: center; justify-content: center; backdrop-filter: blur(5px);">
        <div class="card" style="max-width: 400px; width: 90%; text-align: center; position: relative; animation: slideIn 0.3s ease;">
            <button onclick="document.getElementById('premium-modal').style.display='none'" style="position: absolute; top: 10px; right: 15px; background: transparent; border: none; font-size: 1.5rem; cursor: pointer; color: var(--text-muted);">&times;</button>
            <div style="font-size: 3rem; color: #ffc107; margin-bottom: 1rem;">
                <i class="fa-solid fa-crown"></i>
            </div>
            <h3 style="margin-bottom: 1rem; color: var(--primary-color);">Premium Required</h3>
            <p style="color: var(--text-muted); margin-bottom: 1.5rem;">
                <?php echo isset($translations) ? __('buy_premium_prompt') : 'Premium is required to access this feature.'; ?>
            </p>
            <button class="btn btn-primary" onclick="document.getElementById('premium-modal').style.display='none'" style="width: 100%;">OK</button>
        </div>
    </div>
    <script>
    function showPremiumModal() {
        var modal = document.getElementById('premium-modal');
        if (modal) {
            modal.style.display = 'flex';
        }
    }
    </script>

    <script src="/assets/js/main.js"></script>
</body>
</html>
