<?php

return [

    'production' => false,

    'siteName' => 'The Abbey at Pawleys Island',
    'siteDescription' => 'A community committed to cultivating fully devoted followers of Jesus Christ.',

    // Where the site is served from: GitHub Pages (percy-sketch/abbey-website) at the church's own domain.
    'siteUrl' => 'https://www.theabbeypawleysisland.com',
    'baseUrl' => '/',

    'service' => [
        'day' => 'Sundays',
        'time' => '10:30 AM and 4 PM',
    ],

    // Family Worship (4 PM) is on break for Advent/Christmas. Until 'ends', the
    // announcement bar and the Worship section on Our Beliefs show 10:30 only,
    // with a "returns" note. From 'ends' on, the site goes back to the normal
    // wording on its own — in the browser right away (data-season-* + the
    // script in master.blade.php), and in the HTML at the next build.
    // To reuse for a future break, change these dates; to retire, delete it.
    'familyWorshipBreak' => [
        'ends' => '2027-01-11',
        'resumes' => 'January 17',
        'resumesFull' => 'Sunday, January 17, 2027',
    ],

    // Seasonal pop-up on the homepage. Each entry shows from 'start' through 'end'
    // (Eastern time, both days included), then disappears on its own. It appears on
    // every visit to the homepage. To add Easter etc., add another entry with a new
    // 'id'; only the first one in season is shown.
    'seasonalPopups' => [
        [
            'id' => 'christmas-eve-2026',
            'start' => '2026-12-08',
            'end' => '2026-12-25',
            'image' => 'seasonal/christmas-eve-2026.jpg',
            'alt' => 'Join us for Christmas Eve, 4pm and 6pm, December 24th, at The Abbey at Pawleys Island',
            'caption' => 'Thursday, December 24 &middot; All&nbsp;are&nbsp;welcome',
            'note' => 'Childcare available at the 4pm Service only',
            // Optional: add 'button' => 'Text' and 'url' => '/page' to show a button.
        ],
    ],

    'contact' => [
        'address' => '46 Gathering Lane, Pawleys Island, SC 29585',
        'phone' => '843.314.0277',
        'phoneHref' => '+18433140277',
        'email' => 'info@theabbeypawleysisland.com',
        // Waypoints Weekly newsletter sign-ups go to Shana by email.
        'newsletterEmail' => 'shana@theabbeypawleysisland.com',
        // Wedding and event inquiries go to Paula.
        'weddingsEmail' => 'paula@theabbeypawleysisland.com',
    ],

    'links' => [
        // OnRealm handles giving and the member portal — these are genuinely
        // external, so the static site just needs to link out to them.
        'give' => 'https://onrealm.org/theabbey/give/now',
        'myAbbey' => 'https://onrealm.org/',
        'youtube' => 'https://www.youtube.com/channel/UCJHaxh7fG-EkC2W3a6LZacg',
        // Opens whatever is live (or next scheduled) on the channel.
        'liveStream' => 'https://www.youtube.com/channel/UCJHaxh7fG-EkC2W3a6LZacg/live',
        'facebook' => 'https://www.facebook.com/theabbeypawleys',
        'instagram' => 'https://www.instagram.com/theabbeypawleys/',
    ],

    // Staff shown on /our-team. Bios are carried over from the original site.
    'staff' => [
        [
            'name' => 'Allen Hughes',
            'fullName' => 'The Rev. Dr. Allen Hughes',
            'title' => 'Senior Rector/Pastor',
            'photo' => 'staff-hughes.jpg',
            'bio' => [
                'Allen is married to Louise and they have four children: Chaplin, James, Josh, and Dargan. He is originally from Mt. Pleasant, SC. Allen attended the University of South Carolina, received his MDiv from The University of the South (Sewanee), and completed his Doctor of Ministry at Asbury Seminary.',
                'Allen is the Executive Director of The Anglican Mission in America (AMiA), the Three-Stream Anglican Society of which The Abbey is a part. He has planted churches in Texas and South Carolina. A pastor for 30 years, Allen has a deep commitment to coaching and training leaders and discipleship. Allen oversees The Abbey and mentors the clergy, staff, and ministry leaders.',
            ],
        ],
        [
            'name' => 'Percy Strickland',
            'fullName' => 'Rev. Percy Strickland',
            'title' => 'Assistant Rector/Pastor',
            'photo' => 'staff-strickland.jpg',
            'bio' => [
                'Percy is married to Dr. Angie Strickland (a local Emergency Room physician) and they have six children: Tamon, Essence, Ala, Huck, Jasper and E.D. Lu. He grew up on a hog farm in Spivey’s Corner, NC, but many of his country ways were smoothed out a little when he attended Duke University for his undergraduate studies. Percy received his MDiv from Union Presbyterian Seminary, several years doing doctoral work in Hebrew Bible and a certificate in Anglican Studies from the Ridley Institute.',
                'Before his time here, Percy was a campus minister with InterVarsity Christian Fellowship at the University of Richmond. He was also, for 17 years, the CEO of a ministry to at-risk youth in the East End of Richmond, VA. Percy loves to speak God’s truth (through teaching and preaching), seek God’s truth (through strategic investments in community) and leak God’s truth (through life-on-life discipleship and leadership development) and has been doing that full-time since 1999. Percy works alongside Allen and the entire staff and ministry team to ensure that folks are invested in, encouraged and activated to the ministry to which they are called.',
            ],
        ],
        [
            'name' => 'Capers Barr',
            'fullName' => 'Mr. Capers Barr',
            'title' => 'Executive Pastor/Operations Guide',
            'photo' => 'staff-barr.jpg',
            'bio' => [
                'Capers and his wife Jodi grew up in Charleston and Mt. Pleasant and have been married for 33 years. They have two sons, Capers and Cannon, and a granddaughter, Lee. Capers and his wife, Mary, live with their daughter, Lee, in Mt. Pleasant, and they are expecting their second daughter, Lucy, to arrive in January of this year. Cannon is married to Marguerite, and they live in Georgetown.',
                'Capers is a graduate of the University of South Carolina and the University of South Carolina School of Law. After almost 30 years of practice, Capers left the law and began working full time for the church, most recently as Executive Pastor of an Anglican church in Mt. Pleasant.',
                'Capers grew up spending his summers in Pawleys Island, and he and Jodi are very excited to now call Pawleys Island home.',
                'They are passionate about sharing their story of God’s work in their lives and in their marriage, and they are also passionate about working with the LAMB Institute, which serves orphaned and otherwise underprivileged children in Honduras. They are honored and excited to get to know everyone at The Abbey and to join together to help expand God’s kingdom.',
            ],
        ],
        [
            'name' => 'Bob Grant',
            'fullName' => 'The Rev. Dr. Bob Grant',
            'title' => 'Associate Rector/Pastor',
            'photo' => 'staff-grant.jpg',
            'bio' => [
                'Robert (Bob) Grant is celebrating 58 years of covenant marriage with his wife Sue and they have two adult children, Kelley and Richard. Bob completed a B.A. in Religion, M.A. in Counseling Psychology, and Th.D. in Applied Christianity.',
                'Spanning 55 years of ordained ministry, “Dr Bob” has served as a church planter, pastor, family and marriage counselor, and a certified leader development coach. For 12 years, he hosted “The Dr Bob Grant Show,” a weekday 2-hour live talk radio program in Colorado addressing faith and culture. He currently serves as the U.S. Department of Defense Endorsing Agent for active duty military chaplains in The AMiA. Bob assists at The Abbey in worship, preaching, pastoral care, and discipleship.',
            ],
        ],
        [
            'name' => 'Graham Schuyler',
            'fullName' => 'The Rev. Graham Schuyler',
            'title' => 'Associate Rector/Pastor',
            'photo' => 'staff-schuyler.jpg',
            'bio' => [
                'Graham is married to Wendy, and they have two children: Hannah Grace and Graham Jr. He is originally from New Jersey but left after middle school to attend an all-boys boarding school in North Carolina and he has been in the South ever since. After a term serving in the United States Marine Corps and getting his combat action in Desert Shield and Desert Storm, he graduated from the College of Charleston, where he met his wife Wendy, who is a talented interior designer and furniture salesperson.',
                'Graham and Wendy attended seminary in Ambridge, Pennsylvania, at Trinity School for Ministry. After three years in Knoxville, Tennessee, they discovered the need to get out of the church and go out in the local communities and preach the Gospel to the unchurched. They realized that there are many people out there that are wide open for the Gospel, but do not find themselves going to a church. So together they formed G3 Ministries, which is now home based in Pawleys Island, SC. They are a mission outreach ministry that plants the seed of the Gospel through relationships and earning the right. Graham assists at The Abbey in worship, preaching, discipleship, and youth ministry.',
            ],
        ],
        [
            'name' => 'Paula Johnson',
            'fullName' => 'Paula Johnson',
            'title' => 'Children’s Discipleship Pastor',
            'photo' => 'staff-johnson.jpg',
            'bio' => [
                'Paula is married to Todd and they have four children: Scott, Noah, Sarah, and Hope. She is originally from Sumter, SC. Todd is from Michigan and their children are what locals refer to as “creek ratz” because they have been raised on the inlet.',
                'Paula attended Coastal Carolina College for her undergraduate degree and the University of South Carolina for her MEd. Paula has a passion and heart for children to know they are loved by Jesus. When Paula is not serving the local church she also serves local nonprofits as a board member and through assisting with planning events. She is also active with her children’s schools serving as chaperone, board member, and Team Mom. Paula serves as the Church Administrator and oversees Children’s Ministry at The Abbey.',
            ],
        ],
        [
            'name' => 'Peyton Andreucci',
            'fullName' => 'Peyton Andreucci',
            'title' => 'Student Discipleship Pastor',
            'photo' => 'staff-andreucci.jpg',
            'bio' => [
                'Peyton has a passion for helping students grow as disciples of Jesus through Scripture, intentional discipleship, and authentic community. At The Abbey, his heart is to help students learn what it means to be with Jesus, become like Jesus, and do what Jesus did in every area of their lives. He loves seeing students grow in their faith and discover what it means to follow Jesus in their everyday lives.',
                'Peyton is married to Drew. Outside of ministry, he enjoys spending his free time reading and cheering on his favorite sports teams.',
            ],
        ],
        [
            'name' => 'Tyler Batts',
            'fullName' => 'Tyler Batts',
            'title' => 'Worship Pastor',
            'photo' => 'staff-batts.jpg',
            'bio' => [
                'Tyler serves as the Worship Pastor at The Abbey, where his heart is to serve people through the ministry of worship. He believes worship is more than a song, it’s joining our voices as a community for the purpose of turning our hearts toward Christ.',
                'Tyler, his wife Sammy, and their three children live in Pawleys Island, SC.',
            ],
        ],
        [
            'name' => 'Kasey Weston',
            'fullName' => 'Kasey Weston',
            'title' => 'Administrative Guide',
            'photo' => 'staff-weston.jpg',
            'bio' => [
                'Kasey is married to Taylor, and they are expecting their first child in April. She is originally from Northern New Jersey and attended the University of Massachusetts Amherst, where she was a student athlete on the women’s ice hockey team. Kasey moved to South Carolina during Covid, and she and Taylor have happily made the Lowcountry home.',
                'Kasey serves on staff at The Abbey at Pawleys Island, where she oversees administration and communications, from staff coordination to event planning and outreach. She is known for being exceptionally organized, and she brings that gift to everything she does. What she loves most about her work is helping people: making sure ministries run smoothly so that others are free to connect, serve, and grow in faith. Kasey is grateful to be part of The Abbey family and to play a role in its mission and community.',
            ],
        ],
        [
            'name' => 'Anne Nolen Howard',
            'fullName' => 'Anne Nolen Howard',
            'title' => 'Community Discipleship Guide',
            'photo' => 'staff-howard.jpg',
            'bio' => [
                'Anne Nolen Howard is a lifelong resident of Pawleys Island, a graduate of the University of South Carolina, and a devoted wife and mother. She and her husband, Will, a banker with First Citizens Bank, married in 1999 and have three children: twin daughters, Adams and Nolen, and a son, William.',
                'Anne Nolen grew up in Pawleys Island after her father, The Rt. Rev. Chuck Murphy, was called to serve as Rector of All Saints Church in 1982. Her family later helped plant The Abbey Pawleys Island, founded in 2012 under her father’s leadership.',
                'After working in pharmaceutical sales, Anne Nolen devoted herself to raising her children and later worked alongside her mother, Margaret Murphy, at As For Me and My House, a local shop dedicated to filling homes with the truth of God. Following the shop’s sale in 2019, she spent six years traveling domestically and internationally with No Boundaries International, helping lead others toward restoration and transformation through a personal relationship with Jesus Christ.',
                'Today, Anne Nolen feels called to bring her experiences, training, and personal testimony to her work at The Abbey. With a heart for spiritual breakthrough, authentic community, and the advancement of Kingdom culture, she believes in the power of vulnerable, personal witness to inspire transformation. She is passionate about equipping the Church, fostering meaningful connections, and creating opportunities for people to encounter the living God and experience His transforming work through the Body of Christ.',
            ],
        ],
        [
            'name' => 'Shana Grugan',
            'fullName' => 'Shana Grugan',
            'title' => 'Creative Communications Guide',
            'photo' => 'staff-grugan.jpg',
            'bio' => [
                'Shana Grugan is a visual artist working in acrylic. She was born in Greenville, SC, and studied art at The University of Georgia (BFA, Drawing and Painting). Shana continued her post-graduate studies at The University of South Carolina (MAT, Art Education) and was recognized with the Art Education Graduate Assistant Award. She has taught art in public schools throughout the Carolinas, levels K-12. Beginning in 2017, Shana decided to pursue art after several years of teaching and starting a family.',
                'Her work has been included in juried shows, exhibits, and art collectives throughout the Southeast. A selection of Shana’s work is available at Gregg Irby Gallery, Atlanta, GA, and The Campbell Collective, Greenville, SC. She works from her home studio where she has developed a unique process of arranging and layering images through her preferred medium of acrylic on paper, panel, and canvas.',
                'Recently, Shana has extended her creative calling to work alongside others in The Abbey community. She has collaborated with leadership to visually connect The Abbey logo with the church’s unique model of discipleship, communicating this relational vision in the form of The Abbey Map. Shana enjoys exploring ways visual imagery can communicate conceptual ideas, drawing inspiration from the many ways in which God does this in Scripture. She believes that each person has been given a creative inheritance and has a passion to walk alongside others as they discover this beautiful gift.',
            ],
        ],
        [
            'name' => 'Kevin Figgins',
            'fullName' => 'Kevin Figgins',
            'title' => 'Deacon/Pastoral Resident',
            'photo' => 'staff-figgins.jpg',
            'bio' => [
                'Kevin is married to Tara, and they have five children: Ashtyn, Jada, Elliana, Malachi, and Ivy; two sons-in-law, Andrew and Jonah; and two grandchildren, Auggie and one more on the way. Kevin grew up in Augusta, Georgia. He attended Columbia International University for both his undergraduate and graduate studies in Bible and Theology. He also has a certificate in Anglican Studies from Trinity Anglican Seminary.',
                'Before coming to The Abbey, Kevin and Tara served for more than 20 years in a number of ministry capacities, including church planting, preaching and teaching, inner-city ministry, university ministry, and hospitality. Kevin’s desire is to teach and clarify God’s truth in a way that forms people into maturity, while building and equipping leaders who multiply that maturity in others.',
            ],
        ],
        [
            'name' => 'Sara Williams',
            'fullName' => 'Sara Williams',
            'title' => 'Care Ministry Guide',
            'photo' => 'staff-williams-v2.jpg',
            'bio' => [
                'Sara made Pawleys Island her home in 1982. She married her husband, Dave, at All Saints Church in 1991, and together they have two daughters, Maxie and Grace, along with their two beloved dogs, Lucy and Ella.',
                'Throughout Dave’s Army career, Sara supported military families by leading Family Support Groups, demonstrating her dedication to serving others and building strong communities. When The Abbey was established in 2013, Sara became a member and has been a faithful volunteer from the very beginning.',
                'In August 2022, Sara became the Care Ministry Guide at The Abbey, continuing her passion for caring for others and supporting the needs of the Abbey community.',
            ],
        ],
    ],

    // Intro video in the left-hand slot under the home page cards. (The right-hand slot
    // shows the newest live stream; see 'liveStreamPlaylist' below.)
    'introVideo' => [
        'id' => '-mV-PYWTnhU',
        'title' => 'Abbey Tour',
    ],

    // Homepage "latest live stream" video. This is YouTube's automatic "Live streams"
    // playlist for the channel (the channel ID with UC swapped for UULV), so it always
    // opens on the newest stream with no site update needed.
    'liveStreamPlaylist' => 'UULVJHaxh7fG-EkC2W3a6LZacg',

    // The three cards under the home carousel. Each image is a finished graphic from the
    // legacy site (photo + text baked in), so the alt text carries the full wording.
    'featureCards' => [
        [
            'image' => 'card-hospitality-v2.jpg',
            'alt' => 'Radical Hospitality. We want to know you! The Abbey sanctuary with its timber ceiling, candle chandelier and altar.',
        ],
        [
            'image' => 'card-culture-v2.jpg',
            'alt' => 'Cultural Engagement. Seeing the world through the lens of the Gospel. Worshipers in the pews of The Abbey.',
        ],
        [
            'image' => 'card-renewal-v2.jpg',
            'alt' => 'Spiritual Renewal. Transformed and empowered by the Holy Spirit. The congregation standing in worship at The Abbey.',
        ],
    ],

    // Home page carousel. Slides advance in this order; `panel` (optional) is the taupe
    // text box laid over the photo. Rebuilt as live text from the legacy site's slider graphics.
    'heroSlides' => [
        // Optional keys: 'position' = which part of the photo to keep when it's cropped to fit
        // the screen (CSS object-position, e.g. 'center 40%'); 'title' = the big word across the
        // top (with optional small 'eyebrow' line above it; 'titleAt' => 'bottom' puts it at the bottom); 'panel' = a taupe text box;
        // 'fit' => 'contain' + 'bg' for graphics with baked-in text; 'fit' => 'whole' shows an
        // entire tall photo on wide screens with a blurred copy of it filling the sides.
        [
            'image' => 'hero-exterior-chapel.jpg',
            'position' => '80% 50%',
            'title' => 'Welcome',
            'alt' => 'The white chapel with its stone cross and The Abbey sign, framed by a crape myrtle and live oaks in Spanish moss',
        ],
        [
            'image' => 'hero-2-worship.jpg',
            'position' => 'center 45%',
            'title' => 'Worship',
            'alt' => 'A full sanctuary during Advent worship, beneath a candle chandelier and a timber ceiling',
        ],
        [
            'image' => 'hero-sacrament.jpg',
            // Keep the silver pitcher and the stream of water falling into the font.
            'position' => 'center 44%',
            'title' => 'Sacrament',
            'titleAt' => 'bottom',
            'alt' => 'Water poured from a silver pitcher into the baptismal font by a priest in a white robe and stole',
        ],
        [
            'image' => 'hero-3-blessing.jpg',
            'position' => 'center 40%',
            'title' => 'Blessing',
            'alt' => 'The congregation raises their hands to bless the children and students gathered at the front for the Back to School Blessing',
        ],
        [
            'image' => 'hero-community-eggs.jpg',
            // Keep the middle band of this tall photo, where the children are bending to pick up eggs;
            // the title sits on the grass at the bottom so it doesn't cover any faces.
            'position' => 'center 52%',
            'title' => 'Community',
            'titleAt' => 'bottom',
            'alt' => 'Children bending to gather colorful plastic eggs on the lawn during an Easter egg hunt, one carrying a wicker basket',
        ],
        [
            'image' => 'hero-4-procession.jpg',
            // Show the whole tall photo (ceiling, cross, crucifer and aisle); on phones it fills the screen.
            'fit' => 'whole',
            'position' => 'center 30%',
            'title' => 'Sent Out',
            'titleAt' => 'bottom',
            'alt' => 'A crucifer in a white robe carries the processional cross down the center aisle beneath the sanctuary’s timber trusses and candle chandelier',
        ],
        [
            'image' => 'hero-exterior-brick.jpg',
            'position' => 'center 25%',
            'title' => 'Come visit',
            'alt' => 'The Abbey’s brick church building, with a Celtic cross atop the cupola, under a dramatic evening sky',
        ],
    ],

    // Google Calendar shown on /calendar ("Abbey Public Calendar"). It must stay public
    // (Settings and sharing > Make available to public) or visitors see an empty calendar.
    'publicCalendar' => 'c_5ec40702b67d50fe8f09a7d2401cd9db188198c7309ee3ee6c816241b04386bd@group.calendar.google.com',

    'navigation' => [
        ['title' => 'Who We Are', 'url' => '/who-we-are', 'children' => [
            ['title' => 'Our Beliefs', 'url' => '/our-beliefs'],
            ['title' => 'Our Team', 'url' => '/our-team'],
            ['title' => 'The Map', 'url' => '/the-map'],
            ['title' => 'The Normal Christian Life', 'url' => '/the-normal-christian-life'],
            ['title' => 'Abbey Kids', 'url' => '/abbey-kids'],
            ['title' => 'Youth', 'url' => '/youth'],
            ['title' => 'Live Stream', 'url' => '/live-stream'],
        ]],
        ['title' => 'Latest News', 'url' => '/latest-news'],
        ['title' => 'Calendar', 'url' => '/calendar'],
        ['title' => 'Weddings + Events', 'url' => '/weddings-events'],
        // Provision capital campaign: featured (outlined in Abbey Green) for the campaign season.
        // Remove this line when the campaign ends.
        ['title' => 'Provision', 'url' => '/provision', 'featured' => true],
        ['title' => 'Contact Us', 'url' => '/contact', 'children' => [
            ['title' => 'Get in Touch', 'url' => '/contact'],
            ['title' => 'Give', 'url' => '/give'],
            ['title' => 'My Abbey', 'url' => 'myAbbey', 'external' => true],
        ]],
    ],
];
