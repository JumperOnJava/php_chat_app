<?php

use backend\Controllers\UserController;

require_once __DIR__ . '/../../vendor/autoload.php';

$token = $_COOKIE["auth_token"];
$user = UserController::getUserByToken($token);

?>

<div class="flex flex-col w-full gap-4 text-white font-medium bg-gray-900 p-4" id="profile_page">
    <div class="overflow-hidden flex rounded-2xl m-auto flex-col bg-gray-950">
        <div class="flex-1 flex flex-row m-auto items-center w-lg">
            <button class="flex-1 p-2 bg-orange-500" onclick="showProfileForm()">Profile</button>
            <div class="border-l flex-0"></div>
            <button class="flex-1 p-2 bg-orange-500" onclick="showPasswordForm()">Change Password</button>
        </div>

        <div id="form-container" class="flex flex-row w-full"></div>
    </div>
    <button class="bg-red-500 p-2 rounded-xl self-center" type="button" onclick='logout()'>Log out</button>
</div>
<script src="../js/common.js"></script>

<script>
    window.userData = {
        username: <?= json_encode($user->username ?? '') ?>,
        display_name: <?= json_encode($user->display_name ?? '') ?>,
        email: <?= json_encode($user->email ?? '') ?>
    };

    function showProfileForm() {
        document.getElementById('form-container').innerHTML = `
            <form id="profileForm" class="flex flex-col gap-4 p-4 w-full">
                <div class="flex w-full text-xl font-medium text-center">
                    Edit Profile
                </div>
                <div class="flex items-center justify-between w-full">
                    <label class="flex-1" for="profile_username">Username:</label>
                    <input class="flex-1 border border-white rounded" type="text" id="profile_username" name="username" required>
                </div>
                <div class="flex items-center justify-between w-full">
                    <label class="flex-1" for="profile_display_name">Display Name:</label>
                    <input class="flex-1 border border-white rounded" type="text" id="profile_display_name" name="display_name" required>
                </div>
                <div class="flex items-center justify-between w-full">
                    <label class="flex-1" for="profile_email">E-mail:</label>
                    <input class="flex-1 border border-white rounded" type="email" id="profile_email" name="email" required>
                </div>
                <button class="bg-orange-500 p-2 rounded-xl" type="submit">Update Profile</button>
                <div id="error-message" class="flex flex-row w-full max-w-2xl"></div>

            </form>
        `;
        document.getElementById('error-message').innerHTML = '';
        document.getElementById('profileForm').addEventListener('submit', handleProfileUpdate);
        loadCurrentUserData();
    }

    function showPasswordForm() {
        document.getElementById('form-container').innerHTML = `
            <form id="passwordForm" class="flex flex-col gap-4 p-4 w-full">
                <div class="flex w-full text-xl font-medium text-center">
                    Change Password
                </div>
                <div class="flex items-center justify-between w-full">
                    <label class="flex-1" for="old_password">Old Password:</label>
                    <input class="flex-1 border border-white rounded" type="password" id="old_password" name="old_password" required>
                </div>
                <div class="flex items-center justify-between w-full">
                    <label class="flex-1" for="new_password">New Password:</label>
                    <input class="flex-1 border border-white rounded" type="password" id="new_password" name="new_password" required>
                </div>
                <div class="flex items-center justify-between w-full">
                    <label class="flex-1" for="new_password_repeat">Repeat New Password:</label>
                    <input class="flex-1 border border-white rounded" type="password" id="new_password_repeat" name="new_password_repeat" required>
                </div>
                <button class="bg-orange-500 p-2 rounded-xl" type="submit">Change Password</button>
                <div id="error-message" class="flex flex-row w-full max-w-2xl"></div>
            </form>
        `;
        document.getElementById('error-message').innerHTML = '';
        document.getElementById('passwordForm').addEventListener('submit', handlePasswordChange);
    }

    async function handleProfileUpdate(e) {
        e.preventDefault();
        const username = document.getElementById('profile_username').value;
        const displayName = document.getElementById('profile_display_name').value;
        const email = document.getElementById('profile_email').value;
        const errorDiv = document.getElementById('error-message');

        try {
            await axios.post('../../api/update_profile', {
                username: username,
                display_name: displayName,
                email: email
            });
            errorDiv.innerHTML = '<p style="color: green;">Profile updated successfully!</p>';
        } catch (error) {
            errorDiv.innerHTML = formatError(error);
        }
    }

    async function handlePasswordChange(e) {
        e.preventDefault();
        const oldPassword = document.getElementById('old_password').value;
        const newPassword = document.getElementById('new_password').value;
        const newPasswordRepeat = document.getElementById('new_password_repeat').value;
        const errorDiv = document.getElementById('error-message');

        if (newPassword !== newPasswordRepeat) {
            errorDiv.innerHTML = '<p style="color: red;">Error: New passwords do not match.</p>';
            return;
        }

        try {
            await axios.post('../../api/change_password', {
                old_password: oldPassword,
                new_password: newPassword
            });
            errorDiv.innerHTML = '<p style="color: green;">Password changed successfully!</p>';
            document.getElementById('old_password').value = '';
            document.getElementById('new_password').value = '';
            document.getElementById('new_password_repeat').value = '';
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

    function loadCurrentUserData() {
        try {
            if (document.getElementById('profile_username')) {
                document.getElementById('profile_username').value = window.userData.username;
                document.getElementById('profile_display_name').value = window.userData.display_name;
                document.getElementById('profile_email').value = window.userData.email;
            }
        } catch (error) {
            console.error('Failed to load user data:', error);
        }
    }

    function logout() {
        deleteCookie('auth_token');
        location.reload();
    }

    window.logout = logout;
    window.showProfileForm = showProfileForm;
    window.showPasswordForm = showPasswordForm;
    showProfileForm()
</script>