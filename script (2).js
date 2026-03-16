
function loadGraph(id) {
    fetch("getGraph.php?graphId=" + id)
        .then(res => res.json())
        .then(data => {
            buildTree(data.dataSource);
        })
        .catch(error => console.error("Error loading graph:", error));
}


fetch("data.json")
    .then(res => res.json())
    .then(data => buildTree(data.dataSource));

function buildHierarchy(data) {
    const map = {};
    const roots = [];

    data.forEach(node => {
        map[node.id] = { ...node, children: [] };
    });

    data.forEach(node => {
        if (node.parentId === null) {
            roots.push(map[node.id]);
        } else {
            if (map[node.parentId]) {
                map[node.parentId].children.push(map[node.id]);
            }
        }
    });

    return roots;
}

function getNodeState(node) {
    if (node.parentId === null) {
        return { label: "TE", color: "tr" };
    }

    let state = (node.name5 || "").substring(0, 2).toUpperCase();

    if (state === "TR") {
        return { label: "TR", color: "re" };
    }
    if (state === "TE") {
        return { label: "TE", color: "te" };
    }

    return { label: "TE", color: "te" };
}

function createNode(node) {
    const state = getNodeState(node);

    return `
    <li>
        <span class="tf-nc">
            <div class="node-card node-click" data-id="${node.id}">
                <div class="node-band ${state.color}">
                    ${state.label}
                </div>

                <div class="node-content">
                    <div class="node-avatar">
                        <img src="${node.avatar || ''}" alt="avatar">
                    </div>

                    <div class="node-text">
                        <div class="node-title">
                            <span class="title-line1">${node.name2 || ""}</span>
                            ${node.name3 ? `<span class="title-line2">${node.name3}</span>` : ""}
                        </div>

                        <div class="node-meta">
                            <span class="meta-text">${node.name || ""}</span>
                            <div class="node-actions">
                                <div class="icon-btn reply-btn" data-id="${node.id}">&#8617;</div>
                                <div class="icon-btn menu-btn" data-id="${node.id}">&#8801;</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </span>
    `;
}

function render(nodes) {
    let html = "";
    nodes.forEach(node => {
        html += createNode(node);
        if (node.children && node.children.length > 0) {
            html += "<ul>";
            html += render(node.children);
            html += "</ul>";
        }
        html += "</li>";
    });
    return html;
}

function buildTree(data) {
    const hierarchy = buildHierarchy(data);
    const treeHTML = render(hierarchy);
    document.getElementById("tree-root").innerHTML = treeHTML;

    initPanZoom();
    initNodeEvents();
}

function initPanZoom() {
    const elem = document.querySelector('.tf-tree');
    if (typeof Panzoom !== 'undefined') {
        const panzoom = Panzoom(elem, {
            maxScale: 3,
            minScale: 0.5
        });
        elem.parentElement.addEventListener('wheel', panzoom.zoomWithWheel);
    }
}

function initNodeEvents() {
    document.querySelectorAll(".node-click").forEach(node => {
        node.addEventListener("click", function () {
            const id = this.dataset.id;
            console.log("Node clicked: " + id);
        });
    });

    document.querySelectorAll(".reply-btn").forEach(btn => {
        btn.addEventListener("click", function (e) {
            e.stopPropagation();
            const id = this.dataset.id;
            alert("Reply clicked on node: " + id);
        });
    });

    document.querySelectorAll(".menu-btn").forEach(btn => {
        btn.addEventListener("click", function (e) {
            e.stopPropagation();
            const id = this.dataset.id;
            alert("Menu clicked on node: " + id);
        });
    });
}