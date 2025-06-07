<div class="flex flex-row w-full gap-4 text-white font-medium bg-gray-900" id="add_page">
    <div class="overflow-hidden flex rounded-2xl m-auto flex-col bg-gray-950">
        <div class="flex-1 flex flex-row m-auto items-center w-lg">
            <button class="flex-1 p-2 bg-orange-500 " onclick="showJoinForm()">Join Community</button class="btn">
            <div class="border-l flex-0"></div>
            <button class="flex-1 p-2 bg-orange-500 " onclick="showCreateForm()">Create Community
        </div>

        <div id="form-container" class="flex flex-row w-full"></div>
    </div>
</div>

<script>
    function showJoinForm() {
        document.getElementById('form-container').innerHTML = `
            <form id="joinForm" class="flex flex-col gap-4 p-4 w-full">
<div class="flex w-full text-xl font-medium text-center">
Join Community
</div>
<div class="flex items-center justify-between w-full">
                <label class="flex-1"  for="join_string_id">Community String ID:</label>
                <input class="flex-1 border border-white rounded" type="text" id="join_string_id" name="string_id" required>
</div>
                <button class="bg-orange-500 p-2 rounded-xl" type="submit">Join</button class="btn">
        <div id="error-message"  class="flex flex-row w-full max-w-2xl"></div>
            </form>
        `;
        document.getElementById('error-message').innerHTML = '';
        document.getElementById('joinForm').addEventListener('submit', handleJoin);
    }

    function showCreateForm() {
        document.getElementById('form-container').innerHTML = `
            <form id="createForm" class="flex flex-col gap-4 p-4 w-full">
<div class="flex w-full text-xl font-medium text-center">
Create community
</div>
<div class="flex items-center justify-between w-full">
                <label class="flex-1" for="create_display_name">Display Name:</label>
                <input class="flex-1 border border-white rounded" type="text" id="create_display_name" name="display_name" required><br><br>
</div>
<div class="flex items-center justify-between w-full">
                <label class="flex-1" for="create_string_id">Community String ID:</label>
                <input class="flex-1 border border-white rounded" type="text" id="create_string_id" name="string_id" required>
</div>
                <button class="bg-orange-500 p-2 rounded-xl" type="submit">Create</button class="btn">
        <div id="error-message"  class="flex flex-row w-full max-w-2xl "></div>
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