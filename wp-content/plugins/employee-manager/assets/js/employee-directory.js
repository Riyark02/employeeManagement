
document.addEventListener("DOMContentLoaded", function () {

    const search = document.getElementById("employee-search");
    const department = document.getElementById("department-filter");
    const results = document.getElementById("employee-results");

    if (!search || !department || !results) return;

    let timer;

    function filterEmployees() {

        results.innerHTML = "<p>Loading employees...</p>";

        const data = new URLSearchParams({
            action: "em_filter_employees",
            nonce: emAjax.nonce,
            search: search.value,
            department: department.value
        });

        fetch(emAjax.ajaxurl, {
            method: "POST",
            headers: {
                "Content-Type": "application/x-www-form-urlencoded"
            },
            body: data
        })
        .then(response => response.text())
        .then(html => {
            results.innerHTML = html;
        })
        .catch(() => {
            results.innerHTML = "<p>Something went wrong. Please try again.</p>";
        });
    }

    search.addEventListener("input", function () {
        clearTimeout(timer);
        timer = setTimeout(filterEmployees, 300);
    });

    department.addEventListener("change", filterEmployees);

});
