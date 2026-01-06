@extends('layouts.app')

@section('title', 'Spin the Wheel - Get Love')

@section('content')


    <div class="container">
        <div class="main-container">
            <h2 class="text-center mb-4">🎯 Team Picker</h2>
            <p class="text-center text-muted mb-4">Randomly divide members into teams</p>

            <div class="row">
                <div class="col-md-6">
                    {{-- Settings Panel --}}
                    <div class="settings-panel">
                        <h5>⚙️ Settings</h5>

                        <div class="mb-3">
                            <label class="form-label">Number of Teams</label>
                            <input type="number" class="form-control" id="numTeams" value="2" min="1"
                                max="10">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Members per Team (optional - leave 0 for auto)</label>
                            <input type="number" class="form-control" id="membersPerTeam" value="0" min="0"
                                max="50">
                            <small class="text-muted">Set to 0 to divide equally</small>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Team Names (one per line)</label>
                            <textarea class="form-control" id="teamNames" rows="4" placeholder="Team 1
Team 2
Team 3">Team 1
Team 2</textarea>
                            <small class="text-muted">Enter custom team names or leave default</small>
                        </div>
                    </div>

                    {{-- Members Input Panel --}}
                    <div class="settings-panel">
                        <h5>👥 Members</h5>
                        <div id="membersContainer">
                            <div class="member-input">
                                <input type="text" class="form-control" placeholder="Member name" value="John">
                                <button class="btn btn-danger btn-sm remove-member-btn"
                                    onclick="removeMember(this)">×</button>
                            </div>
                            <div class="member-input">
                                <input type="text" class="form-control" placeholder="Member name" value="Sarah">
                                <button class="btn btn-danger btn-sm remove-member-btn"
                                    onclick="removeMember(this)">×</button>
                            </div>
                            <div class="member-input">
                                <input type="text" class="form-control" placeholder="Member name" value="Mike">
                                <button class="btn btn-danger btn-sm remove-member-btn"
                                    onclick="removeMember(this)">×</button>
                            </div>
                            <div class="member-input">
                                <input type="text" class="form-control" placeholder="Member name" value="Emma">
                                <button class="btn btn-danger btn-sm remove-member-btn"
                                    onclick="removeMember(this)">×</button>
                            </div>
                            <div class="member-input">
                                <input type="text" class="form-control" placeholder="Member name" value="David">
                                <button class="btn btn-danger btn-sm remove-member-btn"
                                    onclick="removeMember(this)">×</button>
                            </div>
                            <div class="member-input">
                                <input type="text" class="form-control" placeholder="Member name" value="Lisa">
                                <button class="btn btn-danger btn-sm remove-member-btn"
                                    onclick="removeMember(this)">×</button>
                            </div>
                        </div>
                        <button class="btn btn-success w-100 mt-2" id="addMemberBtn">+ Add Member</button>
                        <button class="btn btn-primary w-100 mt-2" id="pickTeamsBtn">🎲 Pick Teams</button>
                        <button class="btn btn-secondary w-100 mt-2" id="resetBtn">🔄 Reset</button>
                    </div>
                </div>

                <div class="col-md-6">
                    {{-- Stats --}}
                    <div class="row">
                        <div class="col-6">
                            <div class="stats-box">
                                <h5>Total Members</h5>
                                <p id="totalMembers">6</p>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="stats-box">
                                <h5>Teams</h5>
                                <p id="totalTeams">2</p>
                            </div>
                        </div>
                    </div>

                    {{-- Results --}}
                    <div id="resultsContainer" class="results-container">
                        <h4 class="mb-3">📋 Team Results</h4>
                        <div id="teamsDisplay"></div>
                    </div>

                    {{-- Empty State --}}
                    <div id="emptyState" class="empty-state">
                        <div>👆</div>
                        <h5>Ready to create teams!</h5>
                        <p>Add your members and click "Pick Teams" to get started</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
@section('styles')
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
        }

        .main-container {
            background: white;
            border-radius: 15px;
            padding: 30px;
            margin-top: 30px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.2);
        }

        .settings-panel {
            background: #f8f9fa;
            padding: 20px;
            border-radius: 10px;
            margin-bottom: 20px;
        }

        .member-input {
            margin-bottom: 10px;
            display: flex;
            gap: 10px;
        }

        .member-input input {
            flex: 1;
        }

        .team-result {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 20px;
            border-radius: 10px;
            margin-bottom: 15px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
        }

        .team-result h4 {
            border-bottom: 2px solid white;
            padding-bottom: 10px;
            margin-bottom: 15px;
        }

        .member-badge {
            display: inline-block;
            background: rgba(255, 255, 255, 0.2);
            padding: 8px 15px;
            border-radius: 20px;
            margin: 5px;
            font-weight: 500;
        }

        .results-container {
            display: none;
        }

        .results-container.show {
            display: block;
            animation: fadeIn 0.5s ease-out;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(-20px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .stats-box {
            background: #e3f2fd;
            padding: 15px;
            border-radius: 10px;
            text-align: center;
            margin-bottom: 20px;
        }

        .stats-box h5 {
            color: #1976d2;
            margin: 0;
        }

        .stats-box p {
            font-size: 1.5rem;
            font-weight: bold;
            color: #0d47a1;
            margin: 5px 0 0 0;
        }

        .empty-state {
            text-align: center;
            padding: 60px 20px;
            color: #6c757d;
        }

        .empty-state i {
            font-size: 4rem;
            margin-bottom: 20px;
        }

        .remove-member-btn {
            width: 40px;
        }

        .team-colors {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(150px, 1fr));
            gap: 10px;
            margin-bottom: 15px;
        }

        .color-option {
            height: 50px;
            border-radius: 8px;
            cursor: pointer;
            border: 3px solid transparent;
            transition: all 0.3s;
        }

        .color-option:hover {
            transform: scale(1.05);
            border-color: white;
        }

        .color-option.selected {
            border-color: #fff;
            box-shadow: 0 0 0 3px rgba(0, 0, 0, 0.2);
        }
    </style>
@endsection
@section('scripts')
    <script>
        const membersContainer = document.getElementById('membersContainer');
        const addMemberBtn = document.getElementById('addMemberBtn');
        const pickTeamsBtn = document.getElementById('pickTeamsBtn');
        const resetBtn = document.getElementById('resetBtn');
        const resultsContainer = document.getElementById('resultsContainer');
        const teamsDisplay = document.getElementById('teamsDisplay');
        const emptyState = document.getElementById('emptyState');
        const totalMembersEl = document.getElementById('totalMembers');
        const totalTeamsEl = document.getElementById('totalTeams');
        const numTeamsInput = document.getElementById('numTeams');
        const membersPerTeamInput = document.getElementById('membersPerTeam');
        const teamNamesInput = document.getElementById('teamNames');

        const teamColors = [
            'linear-gradient(135deg, #667eea 0%, #764ba2 100%)',
            'linear-gradient(135deg, #f093fb 0%, #f5576c 100%)',
            'linear-gradient(135deg, #4facfe 0%, #00f2fe 100%)',
            'linear-gradient(135deg, #43e97b 0%, #38f9d7 100%)',
            'linear-gradient(135deg, #fa709a 0%, #fee140 100%)',
            'linear-gradient(135deg, #30cfd0 0%, #330867 100%)',
            'linear-gradient(135deg, #a8edea 0%, #fed6e3 100%)',
            'linear-gradient(135deg, #ff9a56 0%, #ff6a88 100%)',
            'linear-gradient(135deg, #ffecd2 0%, #fcb69f 100%)',
            'linear-gradient(135deg, #e0c3fc 0%, #8ec5fc 100%)'
        ];

        function updateStats() {
            const members = getMembersList();
            totalMembersEl.textContent = members.length;
            totalTeamsEl.textContent = numTeamsInput.value;
        }

        function getMembersList() {
            const inputs = membersContainer.querySelectorAll('input');
            return Array.from(inputs)
                .map(input => input.value.trim())
                .filter(name => name !== '');
        }

        function getTeamNames() {
            const names = teamNamesInput.value
                .split('\n')
                .map(name => name.trim())
                .filter(name => name !== '');

            const numTeams = parseInt(numTeamsInput.value);

            // If not enough names provided, generate default names
            while (names.length < numTeams) {
                names.push(`Team ${names.length + 1}`);
            }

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

        function pickTeams() {
            const members = getMembersList();

            if (members.length === 0) {
                alert('Please add at least one member!');
                return;
            }

            const numTeams = parseInt(numTeamsInput.value);
            const membersPerTeam = parseInt(membersPerTeamInput.value);
            const teamNames = getTeamNames();

            if (numTeams < 1) {
                alert('Number of teams must be at least 1!');
                return;
            }

            if (membersPerTeam > 0 && members.length < numTeams * membersPerTeam) {
                alert(
                    `Not enough members! You need at least ${numTeams * membersPerTeam} members for ${numTeams} teams with ${membersPerTeam} members each.`);
                return;
            }

            // Shuffle members
            const shuffledMembers = shuffleArray(members);

            // Create teams
            const teams = [];

            if (membersPerTeam > 0) {
                // Fixed members per team
                for (let i = 0; i < numTeams; i++) {
                    teams.push({
                        name: teamNames[i],
                        members: shuffledMembers.slice(i * membersPerTeam, (i + 1) * membersPerTeam)
                    });
                }
            } else {
                // Divide equally
                const baseSize = Math.floor(shuffledMembers.length / numTeams);
                const remainder = shuffledMembers.length % numTeams;

                let currentIndex = 0;
                for (let i = 0; i < numTeams; i++) {
                    const size = baseSize + (i < remainder ? 1 : 0);
                    teams.push({
                        name: teamNames[i],
                        members: shuffledMembers.slice(currentIndex, currentIndex + size)
                    });
                    currentIndex += size;
                }
            }

            displayTeams(teams);
        }

        function displayTeams(teams) {
            teamsDisplay.innerHTML = '';

            teams.forEach((team, index) => {
                const teamDiv = document.createElement('div');
                teamDiv.className = 'team-result';
                teamDiv.style.background = teamColors[index % teamColors.length];

                const membersHtml = team.members
                    .map(member => `<span class="member-badge">${member}</span>`)
                    .join('');

                teamDiv.innerHTML = `
                    <h4>${team.name}</h4>
                    <p class="mb-2"><strong>${team.members.length}</strong> member(s)</p>
                    <div>${membersHtml}</div>
                `;

                teamsDisplay.appendChild(teamDiv);
            });

            emptyState.style.display = 'none';
            resultsContainer.classList.add('show');
        }

        function addMember() {
            const memberDiv = document.createElement('div');
            memberDiv.className = 'member-input';
            memberDiv.innerHTML = `
                <input type="text" class="form-control" placeholder="Member name">
                <button class="btn btn-danger btn-sm remove-member-btn" onclick="removeMember(this)">×</button>
            `;
            membersContainer.appendChild(memberDiv);
            updateStats();
        }

        function removeMember(button) {
            if (membersContainer.children.length > 1) {
                button.parentElement.remove();
                updateStats();
            } else {
                alert('You must have at least one member!');
            }
        }

        function reset() {
            resultsContainer.classList.remove('show');
            emptyState.style.display = 'block';
            teamsDisplay.innerHTML = '';
        }

        // Event listeners
        addMemberBtn.addEventListener('click', addMember);
        pickTeamsBtn.addEventListener('click', pickTeams);
        resetBtn.addEventListener('click', reset);
        numTeamsInput.addEventListener('input', updateStats);

        // Update stats when members are added/removed
        membersContainer.addEventListener('input', updateStats);

        // Initialize
        updateStats();
    </script>
@endsection
