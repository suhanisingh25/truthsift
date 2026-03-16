<?php

header('Content-Type: application/json');

$graphId = $_GET['graphId'] ?? 1;

/* ---------- GRAPH 1 DATA ---------- */

$graph1 = [
"dataSource" => [

[
"id" => 0,
"name" => "05-Jan-2026 | Riya Verma",
"name2" => "TickTick is the best app for time",
"name3" => "management",
"parentId" => null,
"avatar" => "/assets-new/img/user-placeholder-icon.svg"
],

[
"id" => 1,
"name" => "05-Jan-2026 | Ridhi Aneja",
"name2" => "Smart reminders keep you on track",
"name3" => "",
"parentId" => 0,
"avatar" => "/assets-new/img/user-placeholder-icon.svg"
],

[
"id" => 2,
"name" => "05-Jan-2026 | Monika Jain",
"name2" => "Best features are paid",
"name3" => "",
"parentId" => 0,
"avatar" => "/assets-new/img/user-placeholder-icon.svg"
],

[
"id" => 3,
"name" => "05-Jan-2026 | Anjali Bansal",
"name2" => "Pomodoro timer helps you stay",
"name3" => "focused",
"parentId" => 0,
"avatar" => "/assets-new/img/user-placeholder-icon.svg"
],

[
"id" => 4,
"name" => "05-Jan-2026 | Neetu Soni",
"name2" => "Too many options can confuse",
"name3" => "some users",
"parentId" => 0,
"avatar" => "/assets-new/img/user-placeholder-icon.svg"
],

[
"id" => 5,
"name" => "05-Jan-2026 | Manishika Gupta",
"name2" => "Habit tracker builds good routines",
"name3" => "",
"parentId" => 0,
"avatar" => "/assets-new/img/user-placeholder-icon.svg"
],

[
"id" => 6,
"name" => "05-Jan-2026 | Neetu Soni",
"name2" => "Sync works best with internet",
"name3" => "",
"parentId" => 2,
"avatar" => "/assets-new/img/user-placeholder-icon.svg"
],

[
"id" => 7,
"name" => "05-Jan-2026 | Neetu Soni",
"name2" => "No advanced goal planning tools",
"name3" => "",
"parentId" => 3,
"avatar" => "/assets-new/img/user-placeholder-icon.svg"
],

[
"id" => 8,
"name" => "05-Jan-2026 | Monika Jain",
"name2" => "Not great for detailed notes",
"name3" => "",
"parentId" => 5,
"avatar" => "/assets-new/img/user-placeholder-icon.svg"
]

]
];


/* ---------- GRAPH 2 DATA ---------- */

$graph2 = [
"dataSource" => [

[
"id"=>0,
"name"=>"06-Mar-2026 | Riya Verma",
"name2"=>"PlayStation VR2 is the best",
"name3"=>"technology for spatial computing",
"parentId"=>null,
"avatar"=>"/assets-new/img/user-placeholder-icon.svg"
],

[
"id"=>1,
"name"=>"06-Mar-2026 | Anjali Bansal",
"name2"=>"Advanced Motion Tracking Technology",
"name3"=>"",
"parentId"=>0,
"avatar"=>"/assets-new/img/user-placeholder-icon.svg"
],

[
"id"=>2,
"name"=>"06-Mar-2026 | Manishika Gupta",
"name2"=>"Requires a PlayStation 5 to work",
"name3"=>"",
"parentId"=>0,
"avatar"=>"/assets-new/img/user-placeholder-icon.svg"
],

[
"id"=>3,
"name"=>"06-Mar-2026 | Ridhi Aneja",
"name2"=>"Smooth Performance and High",
"name3"=>"Refresh Rates",
"parentId"=>0,
"avatar"=>"/assets-new/img/user-placeholder-icon.svg"
],

[
"id"=>4,
"name"=>"06-Mar-2026 | Neetu Soni",
"name2"=>"Restricted Platform Ecosystem",
"name3"=>"",
"parentId"=>0,
"avatar"=>"/assets-new/img/user-placeholder-icon.svg"
],

[
"id"=>5,
"name"=>"06-Mar-2026 | Monika Jain",
"name2"=>"Comfortable Design for Long",
"name3"=>"Sessions",
"parentId"=>0,
"avatar"=>"/assets-new/img/user-placeholder-icon.svg"
],

[
"id"=>6,
"name"=>"06-Mar-2026 | Manishika Gupta",
"name2"=>"Wired Connection Limits Mobility",
"name3"=>"",
"parentId"=>3,
"avatar"=>"/assets-new/img/user-placeholder-icon.svg"
],

[
"id"=>7,
"name"=>"06-Mar-2026 | Anjali Bansal",
"name2"=>"Powerful Immersion with 3D Audio",
"name3"=>"and Haptics",
"parentId"=>4,
"avatar"=>"/assets-new/img/user-placeholder-icon.svg"
],

[
"id"=>8,
"name"=>"06-Mar-2026 | Manishika Gupta",
"name2"=>"Price and Hardware Requirements",
"name3"=>"",
"parentId"=>7,
"avatar"=>"/assets-new/img/user-placeholder-icon.svg"
]

]
];


/* ---------- GRAPH 3 DATA ---------- */

$graph3 = [
"dataSource" => [

[
"id"=>0,
"name"=>"06-Mar-2026 | Riya Verma",
"name2"=>"Meta Quest 3 is the best",
"name3"=>"technology for spatial computing",
"parentId"=>null,
"avatar"=>"/assets-new/img/user-placeholder-icon.svg"
],

[
"id"=>1,
"name"=>"06-Mar-2026 | Anjali Bansal",
"name2"=>"Limited Battery Life",
"name3"=>"",
"parentId"=>0,
"avatar"=>"/assets-new/img/user-placeholder-icon.svg"
],

[
"id"=>2,
"name"=>"06-Mar-2026 | Manishika Gupta",
"name2"=>"Comfortable and Lightweight Design",
"name3"=>"",
"parentId"=>0,
"avatar"=>"/assets-new/img/user-placeholder-icon.svg"
],

[
"id"=>3,
"name"=>"06-Mar-2026 | Ridhi Aneja",
"name2"=>"Powerful Hardware for Immersive",
"name3"=>"Experiences",
"parentId"=>0,
"avatar"=>"/assets-new/img/user-placeholder-icon.svg"
],

[
"id"=>4,
"name"=>"06-Mar-2026 | Neetu Soni",
"name2"=>"Rapid Competition from Other XR",
"name3"=>"Devices",
"parentId"=>0,
"avatar"=>"/assets-new/img/user-placeholder-icon.svg"
],

[
"id"=>5,
"name"=>"06-Mar-2026 | Anjali Bansal",
"name2"=>"Hardware Limitations for Complex",
"name3"=>"Spatial Tasks",
"parentId"=>3,
"avatar"=>"/assets-new/img/user-placeholder-icon.svg"
],

[
"id"=>6,
"name"=>"06-Mar-2026 | Manishika Gupta",
"name2"=>"Growing Developer Support",
"name3"=>"",
"parentId"=>5,
"avatar"=>"/assets-new/img/user-placeholder-icon.svg"
],

[
"id"=>7,
"name"=>"06-Mar-2026 | Monika Jain",
"name2"=>"Large Library of Apps and Games",
"name3"=>"",
"parentId"=>4,
"avatar"=>"/assets-new/img/user-placeholder-icon.svg"
]

]
];

/* ---------- GRAPH 4 DATA ---------- */

$graph4 = [
"dataSource" => [

[
"id" => 0,
"name" => "05-Jan-2026 | Riya Verma",
"name2" => "Google Calendar is the best app",
"name3" => "for time management",
"parentId" => null,
"avatar" => "/assets-new/img/user-placeholder-icon.svg"
],

[
"id" => 1,
"name" => "05-Jan-2026 | Ridhi Aneja",
"name2" => "Excellent integration with Google Apps",
"name3" => "",
"parentId" => 0,
"avatar" => "/assets-new/img/user-placeholder-icon.svg"
],

[
"id" => 2,
"name" => "05-Jan-2026 | Monika Jain",
"name2" => "Too basic for advanced planning",
"name3" => "",
"parentId" => 0,
"avatar" => "/assets-new/img/user-placeholder-icon.svg"
],

[
"id" => 3,
"name" => "05-Jan-2026 | Anjali Bansal",
"name2" => "Color coding improves organization",
"name3" => "",
"parentId" => 0,
"avatar" => "/assets-new/img/user-placeholder-icon.svg"
],

[
"id" => 4,
"name" => "05-Jan-2026 | Neetu Soni",
"name2" => "Limited customization",
"name3" => "",
"parentId" => 0,
"avatar" => "/assets-new/img/user-placeholder-icon.svg"
],

[
"id" => 5,
"name" => "05-Jan-2026 | Manishika Gupta",
"name2" => "Free and reliable",
"name3" => "",
"parentId" => 0,
"avatar" => "/assets-new/img/user-placeholder-icon.svg"
],

[
"id" => 6,
"name" => "05-Jan-2026 | Ridhi Aneja",
"name2" => "Helps build a daily routine",
"name3" => "",
"parentId" => 2,
"avatar" => "/assets-new/img/user-placeholder-icon.svg"
]

]

];
/* ---------- GRAPH 5 DATA ---------- */

$graph5 = [
"dataSource" => [

[
"id" => 0,
"name" => "06-Mar-2026 | Riya Verma",
"name2" => "Apple Vision Pro is the best",
"name3" => "technology for spatial computing",
"parentId" => null,
"avatar" => "/assets-new/img/user-placeholder-icon.svg"
],

[
"id" => 1,
"name" => "06-Mar-2026 | Anjali Bansal",
"name2" => "Strong Apple Ecosystem Integration",
"name3" => "",
"parentId" => 0,
"avatar" => "/assets-new/img/user-placeholder-icon.svg"
],

[
"id" => 2,
"name" => "06-Mar-2026 | Manishika Gupta",
"name2" => "Extremely High Price",
"name3" => "",
"parentId" => 0,
"avatar" => "/assets-new/img/user-placeholder-icon.svg"
],

[
"id" => 3,
"name" => "06-Mar-2026 | Ridhi Aneja",
"name2" => "Unique Eye and Hand Control",
"name3" => "",
"parentId" => 0,
"avatar" => "/assets-new/img/user-placeholder-icon.svg"
],

[
"id" => 4,
"name" => "06-Mar-2026 | Monika Jain",
"name2" => "High-Quality Display Technology",
"name3" => "",
"parentId" => 0,
"avatar" => "/assets-new/img/user-placeholder-icon.svg"
],

[
"id" => 5,
"name" => "06-Mar-2026 | Neetu Soni",
"name2" => "Heavy and not comfortable",
"name3" => "for long use",
"parentId" => 1,
"avatar" => "/assets-new/img/user-placeholder-icon.svg"
],

[
"id" => 6,
"name" => "06-Mar-2026 | Manishika Gupta",
"name2" => "Limited App Ecosystem",
"name3" => "",
"parentId" => 1,
"avatar" => "/assets-new/img/user-placeholder-icon.svg"
],

[
"id" => 7,
"name" => "06-Mar-2026 | Anjali Bansal",
"name2" => "Strong Brand Trust",
"name3" => "and innovation",
"parentId" => 5,
"avatar" => "/assets-new/img/user-placeholder-icon.svg"
],

[
"id" => 8,
"name" => "06-Mar-2026 | Monika Jain",
"name2" => "Powerful Apple Silicon Performance",
"name3" => "",
"parentId" => 2,
"avatar" => "/assets-new/img/user-placeholder-icon.svg"
],

[
"id" => 9,
"name" => "06-Mar-2026 | Neetu Soni",
"name2" => "Battery Limitations",
"name3" => "",
"parentId" => 3,
"avatar" => "/assets-new/img/user-placeholder-icon.svg"
]

]

];
/* ---------- GRAPH 5 DATA ---------- */

$graph5 = [
"dataSource" => [

[
"id" => 0,
"name" => "06-Mar-2026 | Riya Verma",
"name2" => "Apple Vision Pro is the best",
"name3" => "technology for spatial computing",
"parentId" => null,
"avatar" => "/assets-new/img/user-placeholder-icon.svg"
],

[
"id" => 1,
"name" => "06-Mar-2026 | Anjali Bansal",
"name2" => "Strong Apple Ecosystem Integration",
"name3" => "",
"parentId" => 0,
"avatar" => "/assets-new/img/user-placeholder-icon.svg"
],

[
"id" => 2,
"name" => "06-Mar-2026 | Manishika Gupta",
"name2" => "Extremely High Price",
"name3" => "",
"parentId" => 0,
"avatar" => "/assets-new/img/user-placeholder-icon.svg"
],

[
"id" => 3,
"name" => "06-Mar-2026 | Ridhi Aneja",
"name2" => "Unique Eye and Hand Control",
"name3" => "",
"parentId" => 0,
"avatar" => "/assets-new/img/user-placeholder-icon.svg"
],

[
"id" => 4,
"name" => "06-Mar-2026 | Monika Jain",
"name2" => "High-Quality Display Technology",
"name3" => "",
"parentId" => 0,
"avatar" => "/assets-new/img/user-placeholder-icon.svg"
],

[
"id" => 5,
"name" => "06-Mar-2026 | Neetu Soni",
"name2" => "Heavy and not comfortable",
"name3" => "for long use",
"parentId" => 1,
"avatar" => "/assets-new/img/user-placeholder-icon.svg"
],

[
"id" => 6,
"name" => "06-Mar-2026 | Manishika Gupta",
"name2" => "Limited App Ecosystem",
"name3" => "",
"parentId" => 1,
"avatar" => "/assets-new/img/user-placeholder-icon.svg"
],

[
"id" => 7,
"name" => "06-Mar-2026 | Anjali Bansal",
"name2" => "Strong Brand Trust",
"name3" => "and innovation",
"parentId" => 5,
"avatar" => "/assets-new/img/user-placeholder-icon.svg"
],

[
"id" => 8,
"name" => "06-Mar-2026 | Monika Jain",
"name2" => "Powerful Apple Silicon Performance",
"name3" => "",
"parentId" => 2,
"avatar" => "/assets-new/img/user-placeholder-icon.svg"
],

[
"id" => 9,
"name" => "06-Mar-2026 | Neetu Soni",
"name2" => "Battery Limitations",
"name3" => "",
"parentId" => 3,
"avatar" => "/assets-new/img/user-placeholder-icon.svg"
]

]

];


/* ---------- RETURN GRAPH ---------- */

if($graphId == 1){
echo json_encode($graph1);
}

elseif($graphId == 2){
echo json_encode($graph2);
}

elseif($graphId == 3){
echo json_encode($graph3);
}

elseif($graphId == 4){
echo json_encode($graph4);
}

elseif($graphId == 5){
echo json_encode($graph5);
}

else{
echo json_encode(["dataSource"=>[]]);
}

?>