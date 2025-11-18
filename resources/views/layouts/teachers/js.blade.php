{{-- ============================================================= --}}
    {{-- ====================== JAVASCRIPT (Custom) ==================== --}}
    {{-- ============================================================= --}}
    <script>
        function showSection(id) {
            document.querySelectorAll(".section").forEach(s => s.classList.remove("active-section"));
            document.getElementById(id).classList.add("active-section");
        }
    </script>

    {{-- ====================== BOOTSTRAP JS ====================== --}}
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>