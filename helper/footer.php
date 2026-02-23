</body>
<script>
const body = document.body;
const mode = document.getElementById("mode");

mode.addEventListener("click", function () {
    body.classList.toggle("dark-mode");
    if (body.classList.contains("dark-mode")) {
        localStorage.setItem("mode", 'dark');
    } else {
        localStorage.setItem("mode", 'light');
    }
})

let dl = localStorage.getItem("mode");
if (dl == 'dark') {
    body.classList.add("dark-mode");
}
</script>
<!-- <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script> -->
<script src="helper/bootstrap.js"></script>
</html> 