function openForm() {
  document.getElementById("formModal").style.display = "flex";
}
function closeForm() {
  document.getElementById("formModal").style.display = "none";
}
function cariData() {
  let input = document.getElementById("search").value.toLowerCase();
  let rows = document.querySelectorAll("#tabel tbody tr");
  rows.forEach(row => {
    let text = row.innerText.toLowerCase();
    row.style.display = text.includes(input) ? "" : "none";
  });
}
window.onclick = function(e) {
  if (e.target == document.getElementById("formModal")) {
    closeForm();
  }
}
