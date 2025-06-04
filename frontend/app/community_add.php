<div class="flex flex-col w-full" id="add_page">
    <div>
        <button class="btn" onclick="showJoinForm()">Join Community</button class="btn">
        <button class="btn" onclick="showCreateForm()">Create Community</button class="btn">
    </div>
    <br>

    <div id="form-container"></div>
    <div id="error-message"></div>
</div>

<script>
    function showJoinForm() {
        document.getElementById('form-container').innerHTML = `
            <form id="joinForm">
                <label for="join_string_id">Community String ID:</label>
                <input class="border-black border-px border" type="text" id="join_string_id" name="string_id" required>
                <button class="btn" type="submit">Join</button class="btn">
            </form>
        `;
        document.getElementById('error-message').innerHTML = '';
        document.getElementById('joinForm').addEventListener('submit', handleJoin);
    }

    function showCreateForm() {
        document.getElementById('form-container').innerHTML = `
            <form id="createForm">
                <label for="create_display_name">Display Name:</label>
                <input class="border-black border-px border" pe="text" id="create_display_name" name="display_name" required><br><br>
                <label for="create_string_id">Community String ID:</label>
                <input class="border-black border-px border" type="text" id="create_string_id" name="string_id" required>
                <button class="btn" type="submit">Create</button class="btn">
            </form>
        `;
        document.getElementById('error-message').innerHTML = '';
        document.getElementById('createForm').addEventListener('submit', handleCreate);
    }

    async function handleJoin(e) {
        e.preventDefault();
        const stringId = document.getElementById('join_string_id').value;
        const errorDiv = document.getElementById('error-message');

        try {
            await axios.post('../../api/join_community', {
                string_id: stringId
            });
            location.reload();
        } catch (error) {
            errorDiv.innerHTML = formatError(error);
        }
    }

    async function handleCreate(e) {
        e.preventDefault();
        const displayName = document.getElementById('create_display_name').value;
        const stringId = document.getElementById('create_string_id').value;
        const errorDiv = document.getElementById('error-message');

        try {
            await axios.post('../../api/create_community', {
                display_name: displayName,
                string_id: stringId
            });
            location.reload();
        } catch (error) {
            errorDiv.innerHTML = formatError(error);
        }
    }

    function formatError(error) {
        if (error.response && error.response.data) {
            return `<p style="color: red;">Error: ${error.response.data}</p>`;
        } else {
            return `<p style="color: red;">An error occurred. Please try again.</p>`;
        }
    }
</script>