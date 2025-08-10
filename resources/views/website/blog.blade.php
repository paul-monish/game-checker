@extends('website.layouts.main')

@section('content')
<style>
.vertical-item.content-padding .item-content {
    padding: 55px 50px;
    background-color: #3c9bb8;
}
.entry-title, .entry-title:last-child {
    font-size: 30px;
    font-weight: 600;
    line-height: 1;
    margin: 0 0 1em;
    text-transform: capitalize;
    color: #fff;
    font-family: orbitron;
}
.author a {
    text-decoration: none;
    color: #fff;
    font-family: 'Orbitron';
    padding-left: 2px;
}
.blog-main-section {
    padding-top: 200px;
}
.entry-footer {
    align-items: center;
    display: flex;
    justify-content: space-between;
    margin-top: 20px;
}
.entry-content {
    color: #fff;
}

.btn.round, .btn.rounded {
    line-height: 48px;
    min-width: 50px;
    padding: 9px 10px;
    text-transform: lowercase;
    font-family: 'Orbitron';
}
.btn-darkgrey {
    background-color: #1f232b;
    color: #fff;
}
.round {
    border-radius: 50%;
}
.btn.btn-darkgrey:hover{
    background-color: #1d6e8e;
    color: #fff;
    border: 1px solid #000;
} 
.ls.ms {
    background-color: #041820;
    color: #4a4d53;
    border: 1px solid #fff;
    border-radius: 8px;
    /* box-shadow: rgb(11 109 148) 0px 7px 29px 0px; */
    box-shadow: 0 10px 35px 0 rgb(48 181 201);
}
.widget_search input, .widget_product_search input, .widget_mailchimp input {
    border: 1px solid #dedfe0;
    border-radius: 5em;
    max-width: 370px;
    padding: 5px 20px;
    width: 100%;
}
.widget_search button, .widget_mailchimp button, .widget_product_search form input[type=submit], .widget_product_search form:before {
    background-color: transparent;
    border: none;
    bottom: auto;
    line-height: 1;
    margin-top: 0;
    opacity: 1;
    padding: 6px 10px;
    position: absolute;
    right: 5px;
    text-align: center;
    top: 75%;
    transform: translateY(-50%);
    width: 35px;
}
.p-40 {
    padding: 40px;
}
.widget>h3, .widget .widget-title {
    font-size: 20px;
    font-weight: 600;
    line-height: 1;
    color: #fff;
    margin-bottom: 1em;
    text-transform: capitalize;
    font-family: "Orbitron";
}
.widget {
    position: relative;
}
.widget_search button:before, .widget_mailchimp button:before, .widget_product_search form:before {
    content: "\f002";
    font-family: "font awesome 5 free",sans-serif;
    font-size: 14px;
    font-weight: 900;
}
.screen-reader-text {
    clip: rect(1px,1px,1px,1px);
    height: 1px;
    margin: 0;
    overflow: hidden;
    padding: 0;
    position: absolute!important;
    white-space: nowrap;
    width: 1px;
}
.blog-banner{
    background-image: url('./images/banner-bg.jpg');
    background-position: center;
    height: 800px;
    background-repeat: no-repeat;
    background-size: cover;


}

.blog-banner img {
    padding-top: 350px;
    width: 400px;
}
.entry-header a{
	text-decoration: none;
	color: #fff;
}
</style>
<section class="blog-banner">
    <div class="container">
        <div class="row">
            <div class="col-md-10 text-center mx-auto">
                <img src="./images/blog.png" class="img-fluid" alt="">
            </div>
        </div>
    </div>
</section>
<section class="blog-main-section">
    <div class="container">
        <div class="row pb-5">
       
        
            <div class="col-md-8 ">
            <article class="text-center text-sm-left vertical-item ls content-padding box-shadow post type-post status-publish format-standard has-post-thumbnail">
								<div class="item-media post-thumbnail">
									<a href="javascript:;">
										<img src="https://bloggingheros.com/wp-content/uploads/2021/12/New-Project-39.jpg" class="img-fluid" alt="img">
									</a>
									<!-- <span class="cat-links">
										<a href="javascript:;" rel="category tag">
											Academicchess
										</a>
									</span> -->
								</div><!-- .post-thumbnail -->
								<div class="item-content">
									<header class="entry-header">
										<h5 class="entry-title">
											<a href="javascript:;" rel="bookmark">
												Nunc posuere metus sit amet felis rutrum
											</a>
										</h5>
									</header>
									<!-- .entry-header -->
									<div class="entry-content">
										<p>
											Since the standard of play has significantly been raised in woman’s chest over the last few decades,
											there are now several women competing against the top players in the world.
										</p>
									</div><!-- .entry-content -->
									<footer class="entry-footer">
										<div class="entry-meta">
											<span class="byline">
												<span class="author vcard">
													<i class="far fa-user"></i>
													<a class="url fn n" href="javascript:;">John Adamov</a>
												</span>
											</span>
										</div>
										<a href="javascript:;" class="btn btn-darkgrey round">more</a>
									</footer>
								</div><!-- .item-content -->
							</article>
            </div>
            <div class="col-md-4">
        <div class="p-40 ls ms">
								<div class="widget widget_search">
									<h3 class="widget-title">Search</h3>
									<form role="search" method="get" class="search-form" action="">
										
										<input type="search" id="search-form-widget3" class="search-field form-control" placeholder="Search" value="" name="search">
										<button type="submit" class="search-submit">
											<span class="screen-reader-text">Search</span>
										</button>
									</form>
								</div>

							</div>
        </div>
        </div>
            <div class="row pb-5 ">
            <div class="col-md-8 ">
            <article class="text-center text-sm-left vertical-item ls content-padding box-shadow post type-post status-publish format-standard has-post-thumbnail">
								<div class="item-media post-thumbnail">
									<a href="javascript:;">
										<img src="https://jooinn.com/images/playing-checkers-2.png" class="img-fluid" alt="img">
									</a>
									<!-- <span class="cat-links">
										<a href="javascript:;" rel="category tag">
											Academicchess
										</a>
									</span> -->
								</div><!-- .post-thumbnail -->
								<div class="item-content">
									<header class="entry-header">
										<h5 class="entry-title">
											<a href="javascript:;" rel="bookmark">
												Nunc posuere metus sit amet felis rutrum
											</a>
										</h5>
									</header>
									<!-- .entry-header -->
									<div class="entry-content">
										<p>
											Since the standard of play has significantly been raised in woman’s chest over the last few decades,
											there are now several women competing against the top players in the world.
										</p>
									</div><!-- .entry-content -->
									<footer class="entry-footer">
										<div class="entry-meta">
											<span class="byline">
												<span class="author vcard">
													<i class="far fa-user"></i>
													<a class="url fn n" href="javascript:;">John Adamov</a>
												</span>
											</span>
										</div>
										<a href="javascript:;" class="btn btn-darkgrey round">more</a>
									</footer>
								</div><!-- .item-content -->
							</article>
            </div>
            </div>

            <div class="row pb-5 ">
            <div class="col-md-8 ">
            <article class="text-center text-sm-left vertical-item ls content-padding box-shadow post type-post status-publish format-standard has-post-thumbnail">
								<div class="item-media post-thumbnail">
									<a href="javascript:;">
										<img src="https://fast.startgamer.ru/i/images/27948/origin/game_27948_5d905ccd39f37.jpg" class="img-fluid" alt="img">
									</a>
									<!-- <span class="cat-links">
										<a href="javascript:;" rel="category tag">
											Academicchess
										</a>
									</span> -->
								</div><!-- .post-thumbnail -->
								<div class="item-content">
									<header class="entry-header">
										<h5 class="entry-title">
											<a href="javascript:;" rel="bookmark">
												Nunc posuere metus sit amet felis rutrum
											</a>
										</h5>
									</header>
									<!-- .entry-header -->
									<div class="entry-content">
										<p>
											Since the standard of play has significantly been raised in woman’s chest over the last few decades,
											there are now several women competing against the top players in the world.
										</p>
									</div><!-- .entry-content -->
									<footer class="entry-footer">
										<div class="entry-meta">
											<span class="byline">
												<span class="author vcard">
													<i class="far fa-user"></i>
													<a class="url fn n" href="javascript:;">John Adamov</a>
												</span>
											</span>
										</div>
										<a href="javascript:;" class="btn btn-darkgrey round">more</a>
									</footer>
								</div><!-- .item-content -->
							</article>
            </div>
            </div>
            <div class="row pb-5 ">
            <div class="col-md-8 ">
            <article class="text-center text-sm-left vertical-item ls content-padding box-shadow post type-post status-publish format-standard has-post-thumbnail">
								<div class="item-media post-thumbnail">
									<a href="javascript:;">
										<img src="https://bloggingheros.com/wp-content/uploads/2021/12/New-Project-39.jpg" class="img-fluid" alt="img">
									</a>
									<!-- <span class="cat-links">
										<a href="javascript:;" rel="category tag">
											Academicchess
										</a>
									</span> -->
								</div><!-- .post-thumbnail -->
								<div class="item-content">
									<header class="entry-header">
										<h5 class="entry-title">
											<a href="javascript:;" rel="bookmark">
												Nunc posuere metus sit amet felis rutrum
											</a>
										</h5>
									</header>
									<!-- .entry-header -->
									<div class="entry-content">
										<p>
											Since the standard of play has significantly been raised in woman’s chest over the last few decades,
											there are now several women competing against the top players in the world.
										</p>
									</div><!-- .entry-content -->
									<footer class="entry-footer">
										<div class="entry-meta">
											<span class="byline">
												<span class="author vcard">
													<i class="far fa-user"></i>
													<a class="url fn n" href="javascript:;">John Adamov</a>
												</span>
											</span>
										</div>
										<a href="javascript:;" class="btn btn-darkgrey round">more</a>
									</footer>
								</div><!-- .item-content -->
							</article>
            </div>
            </div>

            

       
    </div>
</section>
@endsection