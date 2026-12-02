<div class="post-author d-flex my-5">
    <div class="author-img">
        <img alt="" src="{{ asset('assets/images/author.jpg') }}" class="avatar avatar-100 photo" width="100" height="100">
    </div>

    <div class="author-content pl-4">
        <h4 class="mb-3"><a href="#" title="" rel="author" class="text-capitalize">Themefisher</a></h4>
        <p>Hey there. My name is Liam. I was born with the love for traveling. I also love taking photos with my phone in order to capture moment..</p>

        <a target="_blank" class="author-social" href="#"><i class="ti-facebook"></i></a>
        <a target="_blank" class="author-social" href="#"><i class="ti-twitter"></i></a>
        <a target="_blank" class="author-social" href="#"><i class="ti-google-plus"></i></a>
        <a target="_blank" class="author-social" href="#"><i class="ti-instagram"></i></a>
        <a target="_blank" class="author-social" href="#"><i class="ti-pinterest"></i></a>
        <a target="_blank" class="author-social" href="#"><i class="ti-tumblr"></i></a>
    </div>
</div>

<nav class="post-pagination clearfix border-top border-bottom py-4">
    <div class="prev-post">
        <a href="{{ route('blog_single') }}">
            <span class="text-uppercase font-sm letter-spacing">Next</span>
            <h4 class="mt-3">Intel’s new smart glasses actually look good</h4>
        </a>
    </div>
    <div class="next-post">
        <a href="{{ route('blog_single') }}">
            <span class="text-uppercase font-sm letter-spacing">Previous</span>
            <h4 class="mt-3">Free Two-Hour Delivery From Whole Foods</h4>
        </a>
    </div>
</nav>

<div class="related-posts-block mt-5">
    <h3 class="news-title mb-4 text-center">You May Also Like</h3>
    <div class="row">
        <div class="col-lg-4 col-md-4 col-sm-6">
            <div class="post-block-wrapper mb-4 mb-lg-0">
                <a href="{{ route('blog_single') }}"><img class="img-fluid" src="{{ asset('assets/images/fashion/img-1.jpg') }}" alt="post-thumbnail"/></a>
                <div class="post-content mt-3">
                    <h5><a href="{{ route('blog_single') }}">Intel’s new smart glasses actually look good</a></h5>
                </div>
            </div>
        </div>
        <div class="col-lg-4 col-md-4 col-sm-6">
            <div class="post-block-wrapper mb-4 mb-lg-0">
                <a href="{{ route('blog_single') }}"><img class="img-fluid" src="{{ asset('assets/images/fashion/img-2.jpg') }}" alt="post-thumbnail"/></a>
                <div class="post-content mt-3">
                    <h5><a href="{{ route('blog_single') }}">Free Two-Hour Delivery From Whole Foods</a></h5>
                </div>
            </div>
        </div>
        <div class="col-lg-4 col-md-4 col-sm-6">
            <div class="post-block-wrapper">
                <a href="{{ route('blog_single') }}"><img class="img-fluid" src="{{ asset('assets/images/fashion/img-3.jpg') }}" alt="post-thumbnail"/></a>
                <div class="post-content mt-3">
                    <h5><a href="{{ route('blog_single') }}">Snow and Freezing Rain in Paris Forces the</a></h5>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="comment-area my-5">
    <h3 class="mb-4 text-center">2 Comments</h3>
    <div class="comment-area-box media">
        <img alt="" src="{{ asset('assets/images/blog-user-2.jpg') }}" class="img-fluid float-left mr-3 mt-2">

        <div class="media-body ml-4">
            <h4 class="mb-0">Micle harison </h4>
            <span class="date-comm font-sm text-capitalize text-color"><i class="ti-time mr-2"></i>June 7, 2019 </span>

            <div class="comment-content mt-3">
                <p>Lorem ipsum dolor sit amet, usu ut perfecto postulant deterruisset, libris causae volutpat at est, ius id modus laoreet urbanitas. Mel ei delenit dolores.</p>
            </div>
            <div class="comment-meta mt-4 mt-lg-0 mt-md-0">
                <a href="#" class="text-underline">Reply</a>
            </div>
        </div>
    </div>

    <div class="comment-area-box media mt-5">
        <img alt="" src="{{ asset('assets/images/blog-user-3.jpg') }}" class="mt-2 img-fluid float-left mr-3">

        <div class="media-body ml-4">
            <h4 class="mb-0">John Doe </h4>
            <span class="date-comm font-sm text-capitalize text-color"><i class="ti-time mr-2"></i>June 7, 2019 </span>

            <div class="comment-content mt-3">
                <p>Some consultants are employed indirectly by the client via a consultancy staffing company.</p>
            </div>
            <div class="comment-meta mt-4 mt-lg-0 mt-md-0">
                <a href="#" class="text-underline">Reply</a>
            </div>
        </div>
    </div>
</div>

<form class="comment-form mb-5 gray-bg p-5" id="comment-form">
    <h3 class="mb-4 text-center">Leave a comment</h3>
    <div class="row">
        <div class="col-lg-12">
            <textarea class="form-control mb-3" name="comment" id="comment" cols="30" rows="5" placeholder="Comment"></textarea>
        </div>
        <div class="col-md-6">
            <div class="form-group">
                <input class="form-control" type="text" name="name" id="name" placeholder="Name:">
            </div>
        </div>
        <div class="col-md-6">
            <div class="form-group">
                <input class="form-control" type="text" name="mail" id="mail" placeholder="Email:">
            </div>
        </div>
    </div>

    <input class="btn btn-primary" type="submit" name="submit-contact" id="submit_contact" value="Submit Message">
</form>
