
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Smart Archive Search</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@500;600;700;800&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="assets/style.css">
</head>
<body>

<div class="app">

    <!-- SIDEBAR -->
    <aside class="sidebar">
        <div class="brand">
            <div class="brand-icon">A</div>
            <div>
                <h2>Archive<span>.</span></h2>
                <p>DOCUMENT MANAGEMENT</p>
            </div>
        </div>

        <div class="sidebar-label">WORKSPACE</div>

        <nav class="navigation">
            <a href="#" class="nav-link active">
                <span class="nav-icon">▦</span>
                Overview
            </a>
            <a href="#arsip" class="nav-link">
                <span class="nav-icon">▤</span>
                My Archives
            </a>
            <a href="#pencarian" class="nav-link">
                <span class="nav-icon">⌕</span>
                Search Documents
            </a>
            <a href="#proses" class="nav-link">
                <span class="nav-icon">◷</span>
                Search Process
            </a>
        </nav>

        <div class="sidebar-bottom">
        </div>
    </aside>

    <!-- MAIN CONTENT -->
    <div class="main-content">

        <!-- TOPBAR -->
        <header class="topbar">
            <div class="topbar-right">
                <span class="status-dot"></span>
                <span>System Online</span>
            </div>
        </header>

        <main class="content">

            <!-- PAGE INTRO -->
            <section class="welcome">
                <div>
                    <p class="eyebrow">DOCUMENT WORKSPACE</p>
                    <h1>Manage your archives<span>.</span></h1>
                    <p class="welcome-desc">
                        Organize, explore, and find your documents with ease.
                    </p>
                </div>
                <div class="welcome-decoration">✳</div>
            </section>

            <!-- ARCHIVE SECTION -->
            <div class="section-heading" id="arsip">
                <div>
                    <h2>Archive Explorer</h2>
                    <p>Manage your folders and documents.</p>
                </div>
            </div>

            <div class="workspace-grid">

                <!-- LEFT: FOLDER TREE -->
                <section class="panel archive-panel">
                    <div class="panel-heading">
                        <div class="heading-icon">▤</div>
                        <div>
                            <h3>Folder Structure</h3>
                            <p>Browse your archive directory</p>
                        </div>
                    </div>

                    <div class="archive-location">
                        <span>Current location</span>
                        <strong id="lokasi">Arsip</strong>
                    </div>

                    <div class="tree-container">
                        <ul id="tree"></ul>
                    </div>

                    <div class="panel-divider"></div>

                    <div class="management-heading">
                        <h3>Manage Archive</h3>
                        <p>Add folders and upload documents.</p>
                    </div>

                    <form id="formFolder" class="management-form">
                        <label for="namaFolder">New folder</label>
                        <input
                            id="namaFolder"
                            name="nama"
                            placeholder="Enter folder name"
                            maxlength="100"
                            required
                        >
                        <button type="submit" class="secondary-button">
                            + Create Folder
                        </button>
                    </form>

                    <form id="formUpload" class="management-form">
                        <label for="fileUpload">Upload document</label>
                        <input
                            id="fileUpload"
                            type="file"
                            name="file"
                            required
                        >
                        <button type="submit" class="secondary-button">
                            ↑ Upload Document
                        </button>
                    </form>
                </section>

                <!-- RIGHT: SEARCH -->
                <div class="right-column">

                    <section class="panel search-panel" id="pencarian">
                        <div class="panel-heading">
                            <div class="heading-icon search-icon">⌕</div>
                            <div>
                                <h3>Document Search</h3>
                                <p>Find documents using search algorithms.</p>
                            </div>
                        </div>

                        <form id="formCari">
                            <label for="kata">What are you looking for?</label>

                            <div class="search-input-group">
                                <span class="search-symbol">⌕</span>
                                <input
                                    id="kata"
                                    type="search"
                                    placeholder="Search folder or document name..."
                                    required
                                >
                                <button class="utama" type="submit">
                                    Search
                                </button>
                            </div>

                            <div class="search-options">
                                <div class="option-group">
                                    <span class="option-title">Algorithm</span>
                                    <div class="algorithm-options">
                                        <label class="algorithm-choice">
                                            <input
                                                type="radio"
                                                name="algo"
                                                value="bfs"
                                                checked
                                            >
                                            <span>BFS</span>
                                        </label>

                                        <label class="algorithm-choice">
                                            <input
                                                type="radio"
                                                name="algo"
                                                value="dfs"
                                            >
                                            <span>DFS</span>
                                        </label>
                                    </div>
                                </div>

                                <label class="checkbox-option">
                                    <input type="checkbox" id="pertama">
                                    <span>Stop at first result</span>
                                </label>

                                <label class="speed-option">
                                    <span>Speed</span>
                                    <input
                                        type="range"
                                        id="cepat"
                                        min="1"
                                        max="10"
                                        value="5"
                                    >
                                </label>
                            </div>
                        </form>
                    </section>

                    <!-- FRONTIER -->
                    <section class="panel frontier-panel">
                        <div class="panel-heading">
                            <div class="heading-icon frontier-icon">⇄</div>
                            <div>
                                <h3 id="judulFrontier">Queue (antrean)</h3>
                                <p>Nodes waiting to be explored.</p>
                            </div>
                        </div>

                        <div id="frontier" class="frontier">
                            <span class="hint">Belum ada pencarian.</span>
                        </div>
                    </section>

                    <!-- SEARCH RESULTS -->
                    <section class="panel results-panel">
                        <div class="panel-heading">
                            <div class="heading-icon result-icon">✓</div>
                            <div>
                                <h3>Search Results</h3>
                                <p>Documents matching your query.</p>
                            </div>
                        </div>

                        <ul id="hasil" class="result-list"></ul>
                        <p id="banding" class="hint"></p>
                    </section>

                </div>
            </div>

            <!-- SEARCH PROCESS -->
            <section class="panel process-panel" id="proses">
                <div class="panel-heading">
                    <div class="heading-icon process-icon">⌘</div>
                    <div>
                        <h3>Search Process</h3>
                        <p>Track how the algorithm explores each node.</p>
                    </div>
                </div>

                <div class="table-wrapper">
                    <table>
                        <thead>
                            <tr>
                                <th>Step</th>
                                <th>Node Checked</th>
                                <th id="kolom">Isi queue sesudahnya</th>
                                <th>Match</th>
                            </tr>
                        </thead>
                        <tbody id="log">
                        </tbody>
                    </table>
                </div>
            </section>

            <footer class="footer">
                <span>Smart Archive Search</span>
                <span>Powered by BFS & DFS Algorithms</span>
            </footer>

        </main>
    </div>
</div>

<script src="assets/app.js"></script>
</body>
</html>
