<h2 style="margin: 10px">Suche nach Vorkommen von Tabellennamen</h2>
<style>
  .main-box { margin: 2px; }
  .search-box { display: flex; align-items: center; gap: 8px; max-width: 400px; }
  .search-input-hints { margin: 10px; }
  .search-input-wrapper { position: relative; flex: 1; }
  .search-input-wrapper input {
    width: 100%; box-sizing: border-box; padding: 8px 32px 8px 10px;
    font-size: 16px; border: 1px solid #ccc; border-radius: 4px;
  }
  .search-clear {
    position: absolute; right: 10px; top: 50%; transform: translateY(-50%);
    color: #888; cursor: pointer; display: none;
  }
  .search-clear:hover { color: #333; }
  .search-button { background: none; border: none; font-size: 18px; color: #444; cursor: pointer; padding: 6px; }
  .search-button:hover { color: #000; }
  .search-button:disabled { color: #aaa; cursor: wait; }

  #rangeNav { margin: 20px 0 0; padding: 0; list-style: none; display: flex; flex-wrap: wrap; gap: 8px; }
  #rangeNav a {
    display: inline-block; padding: 4px 10px; border: 1px solid #ccc; border-radius: 14px;
    text-decoration: none; color: #333; background: #fafafa;
  }
  #rangeNav a:hover { background: #eee; }
  #rangeNav .badge {
    display: inline-block; min-width: 18px; margin-left: 6px; padding: 0 6px;
    border-radius: 9px; background: #ddd; color: #333; font-size: 12px; text-align: center;
  }
  #rangeNav .badge.found { background: #2e7d32; color: #fff; }
  #rangeNav .badge.error { background: #b00020; color: #fff; }

  #searchResult { margin-top: 20px; }
  .result-section { margin-bottom: 24px; }
  .result-section h3 { margin: 0 0 8px; font-size: 18px; }
  .result-section .back { font-size: 13px; margin-left: 10px; font-weight: normal; }
  .result-section .status { color: #666; font-style: italic; }
  .result-section .error { color: #b00020; }
  .result-table { border-collapse: collapse; width: 100%; }
  .result-table th, .result-table td {
    border: 1px solid #ddd; padding: 6px 10px; text-align: left; vertical-align: top;
  }
  .result-table th { background: #f3f3f3; }
  .result-table td.text { font-family: monospace; white-space: pre-wrap; word-break: break-word; }
  .result-table .hl { color: #d00000; font-weight: bold; }
  .result-table td.text { font-family: monospace; }
  .result-table td.text .text-scroll {
    max-height: 300px;
    overflow-y: auto;
    white-space: pre-wrap;
    word-break: break-word;
  }
  html { scroll-behavior: smooth; }
</style>
<div class="main-box">
  <a name="top" id="top"></a>
  <div class="search-input-hints">
    Gesucht wird nach Layern wo der Name in den Spalten pfad, data und maintable vorkommen, in der Tabelle layer_attributes im Attribut options und in layer_parameter in options_sql. Außerdem werden die Dateien im Verzeichnis custom/layouts/snippets durchsucht sowie die Definitionen von Views, Materialized Views und Funktionen.
  </div>
  <div class="search-box">
    <div class="search-input-wrapper">
      <input type="text" id="searchTerm" placeholder="Suchbegriff eingeben ...">
      <i class="fa fa-times search-clear" id="clearSearch" title="Eingabe löschen"></i>
    </div>
    <button type="button" class="search-button" id="searchButton" title="Suchen">
      <i class="fa fa-search"></i>
    </button>
  </div>

  <ul id="rangeNav"></ul>

  <div id="searchResult"></div>
</div>

<script>
  const BASE_URL    = "index.php";   // hier die URL des Backends eintragen
  const searchType  = "table";
  const searchRanges = [
    "layer_pfad",
    "layer_data",
    "layer_maintable",
    "attribute_options",
    "layer_parameter",
    "custom_code",
    "views",
    "materialized_views",
    "functions"
  ];
  //   "views",
  //   "materialized_views",
  //   "trigger",
  //   "trigger_functions",

  //   "cronjobs",
  //   "cron_files"

  const searchInput  = document.getElementById("searchTerm");
  const clearIcon    = document.getElementById("clearSearch");
  const searchButton = document.getElementById("searchButton");
  const navList      = document.getElementById("rangeNav");
  const resultDiv    = document.getElementById("searchResult");

  searchInput.addEventListener("input", () => {
    clearIcon.style.display = searchInput.value ? "block" : "none";
  });

  clearIcon.addEventListener("click", () => {
    searchInput.value = "";
    clearIcon.style.display = "none";
    navList.innerHTML = "";
    resultDiv.innerHTML = "";
    searchInput.focus();
  });

  // Escaped den Text und markiert alle Vorkommen des Suchbegriffs rot
  function highlight(text, term) {
    const value = String(text ?? "");
    if (!term) return esc(value);

    const regex = new RegExp("(" + term.replace(/[.*+?^${}()|[\]\\]/g, "\\$&") + ")", "gi");

    // split mit Capture-Gruppe: Treffer stehen an den ungeraden Indizes
    return value
      .split(regex)
      .map((part, i) => i % 2 === 1 ? `<span class="hl">${esc(part)}</span>` : esc(part))
      .join("");
  }

  function esc(value) {
    const div = document.createElement("div");
    div.textContent = value ?? "";
    return div.innerHTML;
  }

  function anchorName(searchRange) {
    return "range_" + searchRange;
  }

  async function searchInRange(searchTerm, searchRange) {
    const params = new URLSearchParams({
      go: "Administratorfunktionen",
      func: "search_table_usages",
      search_type: searchType,
      search_term: searchTerm,
      search_range: searchRange,
      csrf_token: '<? echo $_SESSION['csrf_token']; ?>'
    });
    const response = await fetch(`${BASE_URL}?${params.toString()}`);
    if (!response.ok) {
      throw new Error(`HTTP ${response.status}`);
    }
    return response.json();
  }

  function renderTable(results, searchTerm) {
    const rows = results.map(r => `
      <tr>
        <td>${r.vorkommen_in}</td>
        <td class="text"><div class="text-scroll">${highlight(r.text, searchTerm)}</div></td>
        <td>${esc(r.position)}</td>
      </tr>`).join("");
    return `
      <table class="result-table">
        <thead>
          <tr><th>Vorkommen in</th><th>Text</th><th>Position</th></tr>
        </thead>
        <tbody>${rows}</tbody>
      </table>`;
  }

  function buildLayout() {
    navList.innerHTML = "";
    resultDiv.innerHTML = "";
    const refs = {};

    for (const searchRange of searchRanges) {
      const name = anchorName(searchRange);

      const li = document.createElement("li");
      li.innerHTML = `<a href="#${name}">${esc(searchRange)}<span class="badge">…</span></a>`;
      navList.appendChild(li);

      const section = document.createElement("div");
      section.className = "result-section";
      section.innerHTML = `
        <h3>
          <a name="${name}" id="${name}"></a>${esc(searchRange)}
          <a class="back" href="#top">↑ nach oben</a>
        </h3>
        <div class="status">Wartet ...</div>`;
      resultDiv.appendChild(section);

      refs[searchRange] = {
        badge: li.querySelector(".badge"),
        status: section.querySelector(".status")
      };
    }
    return refs;
  }

  function setBadge(ref, text, cssClass) {
    ref.badge.textContent = text;
    ref.badge.className = "badge" + (cssClass ? " " + cssClass : "");
  }

  async function doSearch() {
    const searchTerm = searchInput.value.trim();
    if (!searchTerm) return;

    searchButton.disabled = true;
    const refs = buildLayout();
    let aborted = false;

    for (const searchRange of searchRanges) {
      const ref = refs[searchRange];

      if (aborted) {
        ref.status.textContent = "Nicht ausgeführt";
        setBadge(ref, "–");
        continue;
      }

      ref.status.textContent = "Suche läuft ...";

      try {
        const data = await searchInRange(searchTerm, searchRange);

        if (!data.success) {
          ref.status.className = "error";
          ref.status.textContent = "Fehler: " + (data.msg || "Suche war nicht erfolgreich");
          setBadge(ref, "!", "error");
          aborted = true;
          continue;
        }

        if (Array.isArray(data.results) && data.results.length > 0) {
          ref.status.outerHTML = renderTable(data.results, searchTerm);
          setBadge(ref, data.results.length, "found");
        } else {
          ref.status.textContent = "Nichts gefunden";
          setBadge(ref, "0");
        }
      } catch (err) {
        ref.status.className = "error";
        ref.status.textContent = "Fehler: " + err.message;
        setBadge(ref, "!", "error");
        aborted = true;
      }
    }

    searchButton.disabled = false;
  }

  searchButton.addEventListener("click", doSearch);
  searchInput.addEventListener("keydown", (e) => {
    if (e.key === "Enter") doSearch();
  });
</script>
