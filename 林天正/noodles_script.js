// 初始化点赞数
console.log("JavaScript 文件已加载！");
let likeCount1 = 0;
let likeCount2 = 0;
let likeCount3 = 0;
let likeCount4 = 0;

// 获取按钮和点赞数显示区域
const likeButton1 = document.getElementById("likeButton1");
const likeCountDisplay1 = document.getElementById("likeCount1");

const likeButton2 = document.getElementById("likeButton2");
const likeCountDisplay2 = document.getElementById("likeCount2");

const likeButton3 = document.getElementById("likeButton3");
const likeCountDisplay3 = document.getElementById("likeCount3");

const likeButton4 = document.getElementById("likeButton4");
const likeCountDisplay4 = document.getElementById("likeCount4");

// 为每个按钮添加点击事件
likeButton1.onclick = function() {
    if (likeCount1 < 5) { // 限制最多点赞 5 次
        likeCount1++;
        likeCountDisplay1.textContent = likeCount1; // 更新页面显示
    } else {
        alert("您已经给这碗拉面点过 5 次赞了！");
    }
};

likeButton2.onclick = function() {
    if (likeCount2 < 5) {
        likeCount2++;
        likeCountDisplay2.textContent = likeCount2;
    } else {
        alert("您已经给这碗拉面点过 5 次赞了！");
    }
};

likeButton3.onclick = function() {
    if (likeCount3 < 5) {
        likeCount3++;
        likeCountDisplay3.textContent = likeCount3;
    } else {
        alert("您已经给这碗拉面点过 5 次赞了！");
    }
};

likeButton4.onclick = function() {
    if (likeCount4 < 5) {
        likeCount4++;
        likeCountDisplay4.textContent = likeCount4;
    } else {
        alert("您已经给这碗拉面点过 5 次赞了！");
    }
};