(function () {
  "use strict";

  // --------------------------
  // Safe helpers
  // --------------------------
  const $id = (id) => document.getElementById(id);

  function on(el, event, handler) {
    if (el) el.addEventListener(event, handler);
  }

  // --------------------------
  // Global: Footer year (safe)
  // --------------------------
  function initFooterYear() {
    const yearEl = $id("year");
    if (yearEl) yearEl.innerText = new Date().getFullYear();
  }

  // --------------------------
  // Global: Customize Modal (safe)
  // --------------------------
  function initCustomizeModal() {
    const backdrop = $id("customizeBackdrop");
    const modal = $id("customizeModal");

    if (!backdrop || !modal) return; // not on this page

    // Expose functions for onclick="openCustomizeModal()" etc.
    window.openCustomizeModal = function () {
      backdrop.classList.add("show");
      modal.classList.add("show");
      loadSettings();
    };

    window.closeCustomizeModal = function () {
      backdrop.classList.remove("show");
      modal.classList.remove("show");
      saveSettings();
    };

    // Tab switching
    document.querySelectorAll(".customize-tab").forEach((tab) => {
      tab.addEventListener("click", () => {
        document.querySelectorAll(".customize-tab").forEach((t) => t.classList.remove("active"));
        document.querySelectorAll(".customize-section").forEach((s) => s.classList.remove("active"));

        tab.classList.add("active");
        const section = $id(tab.dataset.tab);
        if (section) section.classList.add("active");
      });
    });

    // Theme switching
    document.querySelectorAll(".theme-option").forEach((option) => {
      option.addEventListener("click", () => {
        document.querySelectorAll(".theme-option").forEach((o) => o.classList.remove("active"));
        option.classList.add("active");

        const theme = option.dataset.theme;
        if (theme === "dark") document.body.classList.add("dark-theme");
        else document.body.classList.remove("dark-theme");

        localStorage.setItem("wheelTheme", theme);
      });
    });

    // Spin time slider label
    const spinTime = $id("spinTime");
    on(spinTime, "input", (e) => {
      const valEl = $id("spinTimeValue");
      if (valEl) valEl.textContent = e.target.value;
    });

    // Close modal on backdrop click
    on(backdrop, "click", window.closeCustomizeModal);

    // Load theme on startup
    const theme = localStorage.getItem("wheelTheme") || "light";
    if (theme === "dark") document.body.classList.add("dark-theme");

    function saveSettings() {
      const settings = {
        duringSpinSound: $id("duringSpinSound")?.value,
        duringVolume: $id("duringVolume")?.value,
        afterSpinSound: $id("afterSpinSound")?.value,
        afterVolume: $id("afterVolume")?.value,
        displayDuplicates: $id("displayDuplicates")?.checked,
        spinSlowly: $id("spinSlowly")?.checked,
        showTitle: $id("showTitle")?.checked,
        spinTime: $id("spinTime")?.value,
        animateWinner: $id("animateWinner")?.checked,
        launchConfetti: $id("launchConfetti")?.checked,
        autoRemove: $id("autoRemove")?.checked,
        displayPopup: $id("displayPopup")?.checked,
        popupMessage: $id("popupMessage")?.value,
        displayRemoveBtn: $id("displayRemoveBtn")?.checked,
        playSoundOnRemove: $id("playSoundOnRemove")?.checked,
        wheelTitle: $id("wheelTitle")?.value,
        fontSize: $id("fontSize")?.value,
      };

      localStorage.setItem("wheelSettings", JSON.stringify(settings));
      window.dispatchEvent(new CustomEvent("settingsUpdated", { detail: settings }));
    }

    function loadSettings() {
      const saved = localStorage.getItem("wheelSettings");
      if (saved) {
        const settings = JSON.parse(saved);

        if ($id("duringSpinSound")) $id("duringSpinSound").value = settings.duringSpinSound || "ticking";
        if ($id("duringVolume")) $id("duringVolume").value = settings.duringVolume ?? 50;

        if ($id("afterSpinSound")) $id("afterSpinSound").value = settings.afterSpinSound || "subdued";
        if ($id("afterVolume")) $id("afterVolume").value = settings.afterVolume ?? 50;

        if ($id("displayDuplicates")) $id("displayDuplicates").checked = settings.displayDuplicates !== false;
        if ($id("spinSlowly")) $id("spinSlowly").checked = !!settings.spinSlowly;
        if ($id("showTitle")) $id("showTitle").checked = settings.showTitle !== false;

        if ($id("spinTime")) $id("spinTime").value = settings.spinTime ?? 10;
        if ($id("spinTimeValue")) $id("spinTimeValue").textContent = settings.spinTime ?? 10;

        if ($id("animateWinner")) $id("animateWinner").checked = !!settings.animateWinner;
        if ($id("launchConfetti")) $id("launchConfetti").checked = settings.launchConfetti !== false;
        if ($id("autoRemove")) $id("autoRemove").checked = !!settings.autoRemove;

        if ($id("displayPopup")) $id("displayPopup").checked = settings.displayPopup !== false;
        if ($id("popupMessage")) $id("popupMessage").value = settings.popupMessage || "We have a winner!";

        if ($id("displayRemoveBtn")) $id("displayRemoveBtn").checked = settings.displayRemoveBtn !== false;
        if ($id("playSoundOnRemove")) $id("playSoundOnRemove").checked = !!settings.playSoundOnRemove;

        if ($id("wheelTitle")) $id("wheelTitle").value = settings.wheelTitle || "";
        if ($id("fontSize")) $id("fontSize").value = settings.fontSize || "medium";
      }

      // theme active highlight
      const theme = localStorage.getItem("wheelTheme") || "light";
      if (theme === "dark") {
        document.body.classList.add("dark-theme");
        document.querySelectorAll(".theme-option").forEach((o) => o.classList.remove("active"));
        document.querySelector('.theme-option[data-theme="dark"]')?.classList.add("active");
      }
    }

    // expose if your HTML calls these directly
    window.playDuringSound = () => console.log("Playing during spin sound...");
    window.stopDuringSound = () => console.log("Stopping during spin sound...");
    window.playAfterSound = () => console.log("Playing after spin sound...");
    window.stopAfterSound = () => console.log("Stopping after spin sound...");
  }

  // --------------------------
  // Global: handlers (safe)
  // --------------------------
  function initGlobalHandlers() {
    window.handleNew = function () {
      if (typeof window.wheelNumberNew === "function") return window.wheelNumberNew();
      if (typeof window.spinWheelNew === "function") return window.spinWheelNew();
      if (typeof window.teamPickerNew === "function") return window.teamPickerNew();
      if (typeof window.yesNoPickerNew === "function") return window.yesNoPickerNew();
      if (typeof window.numberPickerNew === "function") return window.numberPickerNew();
      alert("New function not available on this page");
    };

    window.handleOpen = function () {
      if (typeof window.wheelNumberOpen === "function") return window.wheelNumberOpen();
      if (typeof window.spinWheelOpen === "function") return window.spinWheelOpen();
      if (typeof window.teamPickerOpen === "function") return window.teamPickerOpen();
      if (typeof window.yesNoPickerOpen === "function") return window.yesNoPickerOpen();
      if (typeof window.numberPickerOpen === "function") return window.numberPickerOpen();
      alert("Open function not available on this page");
    };

    window.handleSave = function () {
      if (typeof window.wheelNumberSave === "function") return window.wheelNumberSave();
      if (typeof window.spinWheelSave === "function") return window.spinWheelSave();
      if (typeof window.teamPickerSave === "function") return window.teamPickerSave();
      if (typeof window.yesNoPickerSave === "function") return window.yesNoPickerSave();
      if (typeof window.numberPickerSave === "function") return window.numberPickerSave();
      alert("Save function not available on this page");
    };
  }

  // --------------------------
  // Page feature: Team Picker
  // (runs only if membersContainer exists)
  // --------------------------
  function initTeamPicker() {
    const membersContainer = $id("membersContainer");
    if (!membersContainer) return;

    const addMemberBtn = $id("addMemberBtn");
    const pickTeamsBtn = $id("pickTeamsBtn");
    const resetBtn = $id("resetBtn");
    const resultsContainer = $id("resultsContainer");
    const teamsDisplay = $id("teamsDisplay");
    const emptyState = $id("emptyState");
    const totalMembersEl = $id("totalMembers");
    const totalTeamsEl = $id("totalTeams");
    const numTeamsInput = $id("numTeams");
    const membersPerTeamInput = $id("membersPerTeam");
    const teamNamesInput = $id("teamNames");

    const teamColors = [
      "linear-gradient(135deg, #667eea 0%, #764ba2 100%)",
      "linear-gradient(135deg, #f093fb 0%, #f5576c 100%)",
      "linear-gradient(135deg, #4facfe 0%, #00f2fe 100%)",
      "linear-gradient(135deg, #43e97b 0%, #38f9d7 100%)",
      "linear-gradient(135deg, #fa709a 0%, #fee140 100%)",
      "linear-gradient(135deg, #30cfd0 0%, #330867 100%)",
      "linear-gradient(135deg, #a8edea 0%, #fed6e3 100%)",
      "linear-gradient(135deg, #ff9a56 0%, #ff6a88 100%)",
      "linear-gradient(135deg, #ffecd2 0%, #fcb69f 100%)",
      "linear-gradient(135deg, #e0c3fc 0%, #8ec5fc 100%)",
    ];

    function getMembersList() {
      const inputs = membersContainer.querySelectorAll("input");
      return Array.from(inputs)
        .map((input) => input.value.trim())
        .filter((name) => name !== "");
    }

    function updateStats() {
      const members = getMembersList();
      if (totalMembersEl) totalMembersEl.textContent = members.length;
      if (totalTeamsEl && numTeamsInput) totalTeamsEl.textContent = numTeamsInput.value;
    }

    function getTeamNames() {
      const names = (teamNamesInput?.value || "")
        .split("\n")
        .map((name) => name.trim())
        .filter((name) => name !== "");

      const numTeams = parseInt(numTeamsInput.value, 10);

      while (names.length < numTeams) names.push(`Team ${names.length + 1}`);
      return names.slice(0, numTeams);
    }

    function shuffleArray(array) {
      const shuffled = [...array];
      for (let i = shuffled.length - 1; i > 0; i--) {
        const j = Math.floor(Math.random() * (i + 1));
        [shuffled[i], shuffled[j]] = [shuffled[j], shuffled[i]];
      }
      return shuffled;
    }

    function displayTeams(teams) {
      teamsDisplay.innerHTML = "";

      teams.forEach((team, index) => {
        const teamDiv = document.createElement("div");
        teamDiv.className = "team-result";
        teamDiv.style.background = teamColors[index % teamColors.length];

        const membersHtml = team.members.map((m) => `<span class="member-badge">${m}</span>`).join("");

        teamDiv.innerHTML = `
          <h4>${team.name}</h4>
          <p class="mb-2"><strong>${team.members.length}</strong> member(s)</p>
          <div>${membersHtml}</div>
        `;
        teamsDisplay.appendChild(teamDiv);
      });

      if (emptyState) emptyState.style.display = "none";
      if (resultsContainer) resultsContainer.classList.add("show");
    }

    function pickTeams() {
      const members = getMembersList();
      if (members.length === 0) return alert("Please add at least one member!");

      const numTeams = parseInt(numTeamsInput.value, 10);
      const membersPerTeam = parseInt(membersPerTeamInput.value, 10);
      const teamNames = getTeamNames();

      if (numTeams < 1) return alert("Number of teams must be at least 1!");

      if (membersPerTeam > 0 && members.length < numTeams * membersPerTeam) {
        return alert(`Not enough members! You need at least ${numTeams * membersPerTeam} members.`);
      }

      const shuffled = shuffleArray(members);
      const teams = [];

      if (membersPerTeam > 0) {
        for (let i = 0; i < numTeams; i++) {
          teams.push({
            name: teamNames[i],
            members: shuffled.slice(i * membersPerTeam, (i + 1) * membersPerTeam),
          });
        }
      } else {
        const baseSize = Math.floor(shuffled.length / numTeams);
        const remainder = shuffled.length % numTeams;

        let currentIndex = 0;
        for (let i = 0; i < numTeams; i++) {
          const size = baseSize + (i < remainder ? 1 : 0);
          teams.push({
            name: teamNames[i],
            members: shuffled.slice(currentIndex, currentIndex + size),
          });
          currentIndex += size;
        }
      }

      displayTeams(teams);
    }

    window.removeMember = function (button) {
      if (membersContainer.children.length > 1) {
        button.parentElement.remove();
        updateStats();
      } else {
        alert("You must have at least one member!");
      }
    };

    function addMember() {
      const memberDiv = document.createElement("div");
      memberDiv.className = "member-input";
      memberDiv.innerHTML = `
        <input type="text" class="form-control" placeholder="Member name">
        <button class="btn btn-danger btn-sm remove-member-btn" onclick="removeMember(this)">×</button>
      `;
      membersContainer.appendChild(memberDiv);
      updateStats();
    }

    function reset() {
      resultsContainer?.classList.remove("show");
      if (emptyState) emptyState.style.display = "block";
      if (teamsDisplay) teamsDisplay.innerHTML = "";
    }

    on(addMemberBtn, "click", addMember);
    on(pickTeamsBtn, "click", pickTeams);
    on(resetBtn, "click", reset);
    on(numTeamsInput, "input", updateStats);
    on(membersContainer, "input", updateStats);

    updateStats();
  }

  // --------------------------
  // IMPORTANT:
  // Your file also contains TWO different wheel implementations
  // (Number Picker wheel + Spin Wheel options).
  //
  // They both use the same IDs like:
  // - wheel
  // - spinBtn
  // - resultModal
  // - modalBackdrop
  //
  // That CANNOT work together on the same page and causes duplicates.
  //
  // Best practice: split them into separate JS files per page.
  // --------------------------

  // Startup
  window.addEventListener("DOMContentLoaded", () => {
    initFooterYear();
    initCustomizeModal();
    initGlobalHandlers();
    initTeamPicker();
  });
})();
