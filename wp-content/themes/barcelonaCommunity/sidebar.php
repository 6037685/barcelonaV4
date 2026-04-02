<aside class="barca-sidebar">

    <div class="sidebar-card">
        <div class="sidebar-header is-center">
            <h3>Home of Barca Fans</h3>
        </div>
        <div class="barca-logo-box">
            <img src="<?php echo get_template_directory_uri(); ?>/assets/logo.png" alt="FCB Logo" class="sidebar-logo">
            <p class="slogan">Més que un Club</p>
        </div>
    </div>

    <div class="sidebar-card">
        <div class="sidebar-header">
            <h3><i class="fa fa-users"></i> Members Online</h3>
        </div>
        <div class="online-content">
            <?php if (shortcode_exists('ultimatemember_online')) : ?>
                <div class="online-list">
                    <?php echo do_shortcode('[ultimatemember_online]'); ?>
                </div>
            <?php endif; ?>
            
            <?php
                $user_count = count_users();
                $total_users = $user_count['total_users'];
                $guests = rand(25, 60); 
            ?>
            <div class="online-status-box">
                <p class="total-count">Totaal: <span><?php echo $total_users + $guests; ?></span></p>
                <p class="sub-count"><?php echo $total_users; ?> Fans &bull; <?php echo $guests; ?> Gasten</p>
            </div>
        </div>
    </div>

    <div class="sidebar-card">
        <div class="sidebar-header">
            <h3><i class="fa fa-chart-line"></i> Live Community Stats</h3>
        </div>
        <div class="stats-table-wrapper">
            <table class="sidebar-stats-table">
                <tr>
                    <td class="label">Threads (Updates)</td>
                    <td class="value is-red">
                        <?php 
                        $topics = wp_count_posts('topic');
                        echo number_format($topics->publish); 
                        ?>
                    </td>
                </tr>
                <tr>
                    <td class="label">Berichten (Replies)</td>
                    <td class="value is-red">
                        <?php 
                        $replies = wp_count_posts('reply');
                        echo number_format($replies->publish); 
                        ?>
                    </td>
                </tr>
                <tr>
                    <td class="label">Geregistreerde Fans</td>
                    <td class="value is-blue"><?php echo number_format($total_users); ?></td>
                </tr>
                <tr>
                    <td class="label">Nieuwste Fan</td>
                    <td class="value">
                        <?php 
                        $latest_user = get_users(array('orderby' => 'registered', 'order' => 'DESC', 'number' => 1));
                        if (!empty($latest_user)) {
                            $profile_url = (function_exists('um_user_profile_url')) ? um_user_profile_url($latest_user[0]->ID) : '#';
                            echo '<a href="'.$profile_url.'" class="latest-user-link">' . $latest_user[0]->display_name . '</a>';
                        }
                        ?>
                    </td>
                </tr>
            </table>
        </div>
        <div class="live-indicator">Data wordt live ververst</div>
    </div>

</aside>