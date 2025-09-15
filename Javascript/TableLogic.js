const table = document.querySelector("table");
const tbody = table.querySelector("tbody");
  let allRows = Array.from(tbody.querySelectorAll("tr")); // Original-Daten
  let filteredRows = [...allRows]; // gefilterte Daten
  let rowsPerPage = 10;
  const pagination = document.getElementById("pagination");
  let currentPage = 1;
  let sortDirections = {};

  function displayPage(page) {
    currentPage = page;
    filteredRows.forEach(row => row.style.display = "none");
    const start = (page - 1) * rowsPerPage;
    const end = Number(start) + Number(rowsPerPage);
    filteredRows.slice(start, end).forEach(row => row.style.display = "");
    renderPagination(page);
  }

  function renderPagination(page) {
    pagination.innerHTML = "";
    const totalPages = Math.ceil(filteredRows.length / rowsPerPage);

    // Button für Zurück
    const prevBtn = document.createElement("button");
    prevBtn.textContent = "‹‹";
    prevBtn.classList.add("btn");
    prevBtn.classList.add("btn-primary");
    prevBtn.classList.add("m-1");
    prevBtn.disabled = page === 1;
    prevBtn.addEventListener("click", () => displayPage(page - 1));
    pagination.appendChild(prevBtn);

    // vorherige 2 Seiten
    for (let i = page - 2; i < page; i++) {
      if (i >= 1) {
        const btn = document.createElement("button");
        btn.textContent = i;
        btn.classList.add("btn");
        btn.classList.add("btn-primary");
        btn.classList.add("m-1");
        btn.addEventListener("click", () => displayPage(i));
        pagination.appendChild(btn);
      }
    }

    // aktuelle Seite
    const currentBtn = document.createElement("button");
    currentBtn.textContent = page;
    currentBtn.classList.add("active");
    currentBtn.classList.add("btn");
    currentBtn.classList.add("btn-success");
    currentBtn.classList.add("m-1");
    currentBtn.disabled = true;
    pagination.appendChild(currentBtn);

    // nächste 2 Seiten
    for (let i = page + 1; i <= page + 2; i++) {
      if (i <= totalPages) {
        const btn = document.createElement("button");
        btn.textContent = i;
        btn.classList.add("btn");
        btn.classList.add("btn-primary");
        btn.classList.add("m-1");
        btn.addEventListener("click", () => displayPage(i));
        pagination.appendChild(btn);
      }
    }

    // Button für Weiter
    const nextBtn = document.createElement("button");
    nextBtn.textContent = "››";
    nextBtn.classList.add("btn");
    nextBtn.classList.add("btn-primary");
    nextBtn.classList.add("m-1");
    nextBtn.disabled = page === totalPages;
    nextBtn.addEventListener("click", () => displayPage(page + 1));
    pagination.appendChild(nextBtn);
  }

  // Sortierfunktion
  function sortTableByColumn(columnIndex) {
    const direction = sortDirections[columnIndex] === "asc" ? "desc" : "asc";
    sortDirections[columnIndex] = direction;

    filteredRows.sort((a, b) => {
      let aText = a.children[columnIndex].innerText;
      let bText = b.children[columnIndex].innerText;

      // Wenn numerisch, als Zahl vergleichen
      const aNum = parseFloat(aText.replace(",", "."));
      const bNum = parseFloat(bText.replace(",", "."));
      if (!isNaN(aNum) && !isNaN(bNum)) {
        return direction === "asc" ? aNum - bNum : bNum - aNum;
      } else {
        return direction === "asc"
          ? aText.localeCompare(bText)
          : bText.localeCompare(aText);
      }
    });

    filteredRows.forEach(row => tbody.appendChild(row));
    displayPage(1);
  }

  // Klick-Events auf Header
  table.querySelectorAll("thead th").forEach(th => {
    th.addEventListener("click", () => {
      const index = parseInt(th.dataset.index);
      sortTableByColumn(index);
    });
  });

  // Suchfunktion
  document.getElementById("searchBox").addEventListener("input", function () {
    const term = this.value.toLowerCase();
    filteredRows = allRows.filter(row => {
      return Array.from(row.cells).some(cell =>
        cell.textContent.toLowerCase().includes(term)
      );
    });
    filteredRows.forEach(row => tbody.appendChild(row)); // Reihenfolge im DOM halten
    displayPage(1);
  });

  function ChangeRowPerPage(obj){
    rowsPerPage = obj.value;
    displayPage(1);
  }

  // Start
  displayPage(1);