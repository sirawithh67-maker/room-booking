const search = document.querySelector("#list-search");

if (search) {
    const table = document.querySelector("#record-table");
    const rows = [...table.tBodies[0].rows];
    const empty = document.querySelector("#no-search-results");
    const announcement = document.querySelector("#filter-announcement");

    search.addEventListener("input", () => {
        const term = search.value.trim().toLocaleLowerCase("th");
        let matches = 0;

        for (const row of rows) {
            const fields = [...row.cells].slice(0, -1).map((cell) => cell.textContent);
            row.hidden = !fields.join(" ").toLocaleLowerCase("th").includes(term);
            if (!row.hidden) matches++;
        }

        table.hidden = matches === 0;
        empty.hidden = matches !== 0;
        announcement.textContent = "แสดง " + matches + " จาก " + rows.length + " รายการ";
    });
}
