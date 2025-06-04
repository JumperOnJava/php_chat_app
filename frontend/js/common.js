function setCookie(name, value, days) {
    const expires = days
        ? "; expires=" + new Date(Date.now() + days * 86400 * 1000).toUTCString()
        : "";
    document.cookie = name + "=" + encodeURIComponent(value) + expires + "; path=/";

    console.log("cookie: " + document.cookie);
}

function getCookie(name) {
    return document.cookie
        .split('; ')
        .find(row => row.startsWith(name + '='))
        ?.split('=')[1];
}

function deleteCookie(name) {
    document.cookie = name + "=; expires=Thu, 01 Jan 1970 00:00:00 UTC; path=/;";
}

function urlMove(relativePath) {
    const currentPath = window.location.pathname;
    window.location.href = currentPath + relativePath;
}
