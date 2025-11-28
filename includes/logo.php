<?php
// Check if the logo is being displayed in the sidebar
$inSidebar = isset($inSidebar) ? $inSidebar : true;
?>

<div class="logo <?php echo $inSidebar ? 'sidebar-logo' : ''; ?>">
    <div class="logo-icon">
        <span>SMS</span>
    </div>
    <div class="logo-text">
        <div class="logo-title">School Management</div>
        <div class="logo-subtitle">Streamline Education</div>
    </div>
</div>

<style>
    .logo {
        display: flex;
        align-items: center;
        gap: 0.75rem;
    }
    
    .logo-icon {
        width: 40px;
        height: 40px;
        background-color: #ffffff;
        border-radius: 8px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: bold;
        font-size: 1rem;
        color: #4f46e5;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
    }
    
    .logo-text {
        display: flex;
        flex-direction: column;
    }
    
    .logo-title {
        font-weight: 600;
        font-size: 1rem;
        line-height: 1.2;
        color: #ffffff;
    }
    
    .logo-subtitle {
        font-size: 0.75rem;
        color: rgba(255, 255, 255, 0.7);
    }
    
    /* For non-sidebar logos (like login page) */
    .logo:not(.sidebar-logo) .logo-icon {
        background-color: #4f46e5;
        color: #ffffff;
    }
    
    .logo:not(.sidebar-logo) .logo-title {
        color: #4f46e5;
    }
    
    .logo:not(.sidebar-logo) .logo-subtitle {
        color: #64748b;
    }
</style> 