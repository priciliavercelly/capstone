<style>
    :root {
        --primary: #4f5de4;
        --primary-light: #6a7cff;
        --primary-dark: #3a4bd9;
        --secondary: #0f1f3d;
        --secondary-light: #1d2f52;
        --accent-1: #00c9a7;
        --accent-2: #ff6b9d;
        --accent-3: #ffc145;
        --text-dark: #333;
        --text-light: #c9d1e3;
        --white: #ffffff;
        --gray: #eee;
        --success: #28a745;
        --danger: #dc3545;
        --warning: #ffc107;
        --shadow: 0 10px 20px rgba(0, 0, 0, 0.15);
        --shadow-light: 0 5px 15px rgba(0, 0, 0, 0.08);
        --border-radius: 20px;
        --transition: all 0.3s ease;
    }

    * {
        box-sizing: border-box;
        margin: 0;
        padding: 0;
    }

    body {
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        background: var(--primary);
        color: var(--text-dark);
        line-height: 1.6;
        overflow-x: hidden;
    }

    .container {
        display: flex;
        min-height: 100vh;
    }

    /* Content Area */
    .content {
        margin-left: 250px;
        padding: 20px 30px;
        width: calc(100% - 250px);
        min-height: 100vh;
    }

    @media (max-width: 768px) {
        .content {
            margin-left: 0;
            width: 100%;
            padding: 20px;
            margin-top: 60px;
        }
    }
</style>