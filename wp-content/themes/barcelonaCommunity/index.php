<?php get_header(); ?>

<div style="background: #004d98; padding: 15px 0; border-bottom: 4px solid #a50044; position: sticky; top: 0; z-index: 999;">
    <div class="container" style="display: flex; justify-content: space-between; align-items: center; max-width: 1200px; margin: 0 auto; padding: 0 20px;">
        <div class="breadcrumb-nav" style="color: #fff; font-weight: 500; font-family: sans-serif; font-size: 14px;">
            <a href="<?php echo home_url(); ?>" style="color: #edbb00; text-decoration: none;">HOME</a> 
            <span style="margin: 0 10px; opacity: 0.5;">/</span> 
            <span style="text-transform: uppercase;"><?php is_front_page() ? print 'LATEST UPDATES' : the_title(); ?></span>
        </div>
        
        <?php if ( is_user_logged_in() ) : ?>
            <a href="<?php echo home_url('/forums/forum/club-updates/#new-post'); ?>" 
               style="background: #a50044; color: #fff; padding: 12px 25px; border-radius: 5px; text-decoration: none; font-weight: 800; font-size: 13px; box-shadow: 0 4px 10px rgba(0,0,0,0.3); transition: 0.3s; border: none; cursor: pointer; text-transform: uppercase;">
                + Schrijf een bericht
            </a>
        <?php else : ?>
            <a href="<?php echo wp_login_url(); ?>" style="background: #edbb00; color: #004d98; padding: 10px 20px; border-radius: 5px; text-decoration: none; font-weight: bold; font-size: 13px;">
                LOG IN OM TE POSTEN
            </a>
        <?php endif; ?>
    </div>
</div>

<main class="barca-container" style="padding: 40px 0; background-color: #f0f2f5; min-height: 90vh; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;">
    <div class="container" style="max-width: 1200px; margin: 0 auto; padding: 0 20px;">
        
        <div class="main-layout-wrapper" style="display: flex; gap: 30px; flex-wrap: wrap;">
            
            <div class="main-content" style="flex: 1; min-width: 0;">
                
                <div class="content-card" style="background: #fff; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.08); border: 1px solid #e1e4e8;">
                    
                    <div style="padding: 25px; border-bottom: 1px solid #f0f0f0; background: #fff; border-radius: 8px 8px 0 0;">
                        <h1 style="margin: 0; color: #004d98; font-size: 26px; font-weight: 800;">
                            <?php is_front_page() ? print 'Wat gebeurt er nu bij de club?' : the_title(); ?>
                        </h1>
                    </div>

                    <div style="padding: 30px;" class="entry-content">
                        <?php 
                        if ( is_front_page() ) {
                            // Toon de lijst met alle forum onderwerpen op de homepagina
                            echo do_shortcode('[bbp-topic-index]'); 
                        } else {
                            if ( have_posts() ) : while ( have_posts() ) : the_post();
                                the_content();
                            endwhile; endif;
                        }
                        ?>
                    </div>

                </div>
            </div>

            <aside class="sidebar" style="width: 320px; flex-shrink: 0;">
                <div style="background: #004d98; color: #fff; padding: 25px; border-radius: 8px; margin-bottom: 25px; border-left: 6px solid #a50044;">
                    <h3 style="margin: 0 0 10px; color: #edbb00; text-transform: uppercase; font-size: 16px;">Més que un Club</h3>
                    <p style="font-size: 14px; line-height: 1.6; opacity: 0.9; margin: 0;">Welkom bij de community! Deel hier je mening over transfers en de wedstrijd.</p>
                </div>

                <div class="widgets-area">
                    <?php get_sidebar(); ?>
                </div>
            </aside>

        </div>

    </div>
</main>

<style>
    #bbpress-forums fieldset.bbp-form { border: 1px solid #ddd; padding: 20px; border-radius: 8px; background: #fafafa; }
    .bbp-submit-wrapper { margin-top: 15px; text-align: right; }
    #bbpress-forums button.submit { background: #a50044 !important; border: none !important; color: #fff !important; padding: 12px 25px !important; border-radius: 4px !important; cursor: pointer; font-weight: bold; }
    /* Style voor de lijst op de homepagina */
    li.bbp-header, li.bbp-footer { background: #004d98 !important; color: #fff !important; text-transform: uppercase; font-size: 12px; }
    li.bbp-body ul.topic { padding: 15px !important; border-bottom: 1px solid #eee; }
</style>

<?php get_footer(); ?>