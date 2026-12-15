# 快吃 kuaieat · 手绘涂鸦风规范

个人饮食手账 WordPress 主题：记录吃了什么、在哪儿吃、多标签、随记与 0–9 张图，文字优先；不做探店，不做减脂计划。

## 目录

| 路径 | 用途 |
|---|---|
| `style/STYLE.md` | 唯一规范入口，令牌与组件规格以本文件为准 |
| `style/sample.html` | 样板页，自包含可离线打开；类名、状态、数值的最终示例 |
| `assets/css/` | `tokens` 变量 → `base` 基础 → `components` 组件 → `layout` 版式；`admin.css` 后台元框 |
| `assets/js/` | `app.js` 前台（随手记、删前确认）；`admin.js` 后台（选图、上限 9 张） |
| `inc/` | `setup` 支持与查询、`post-types` 内容模型、`meta` 元框与保存、`template-tags` 助手、`front-actions` 前台动作、`enqueue` 资源 |
| `template-parts/` | `sprite` 涂鸦符号、`record-card` 记录卡、`composer` 随手记、`feed-loop` 列表、`sidebar` 侧栏卡、`records-layout` 归档版式 |

改动顺序：先改本文件 → 同步 `sample.html` → 再改主题代码。

## 令牌

### 颜色

| 名称 | 值 | 变量 | 用途 |
|---|---|---|---|
| 墨黑 Ink | `#2c2c2c` | `--color-ink` | 虚线边框、正文、标题 |
| 奶白 Cream | `#fffef5` | `--color-cream` | 页面与卡片底色（同色，靠虚线与彩影分层） |
| 标记红 | `#ff6b6b` | `--color-marker-red` | 按钮默认影、卡片 hover 影、地点钉、圈注、聚焦描边 |
| 标记青 | `#4ecdc4` | `--color-marker-teal` | hover 影、焦点框、下划线、链接与早餐底 |
| 标记黄 | `#ffd93d` | `--color-marker-yellow` | 默认卡影、胶带、高亮、标签 hover、聚焦硬影 |
| 橄榄 | `#a98d16` | `--color-olive` | 暗强调；仅用于压在黄底上的文字与印章 |

### 字体

- `--font-display`：`'Baloo 2', 'Comic Sans MS', 'PingFang SC', 'Microsoft YaHei', sans-serif`（标题、按钮、标签、印章、数字）
- `--font-body`：`'Nunito', 'Segoe UI', system-ui, 'PingFang SC', 'Microsoft YaHei', sans-serif`（正文、说明）
- 加载：Baloo 2 600/800，Nunito 400/600/700（Google Fonts）；中文回退系统黑体加粗
- 禁用等宽字体；字重只用 400 / 600 / 800

### 字阶

| 角色 | 字体 | 字重 | 字号 / 行高 | 字距 | 样板类 |
|---|---|---|---|---|---|
| display | display | 800 | 44 / 1.1 | .02em | `.hero__title` `.stat-big` |
| heading | display | 800 | 32 / 1.22 | 0 | `.section__title` `.card-title` |
| subheading | display | 600 | 24 / 1.3 | 0 | `.card-title--sub` |
| body-lg | body | 600 | 18 / 1.6 | 0 | `.hero__lead` |
| body | body | 400 | 16 / 1.65 | 0 | `.card-text` `.field` |
| label | display | 600 | 13–14 / 1.35 | .12em 大写 | `.eyebrow` `.meal` `.stamp` `.mini-label` |

### 间距 / 圆角 / 阴影

- 间距基数 8：8 / 16 / 24 / 32 / 48 / 64 / 96
- 圆角统一 `--radius-card: 2px`；`--radius-doodles: 60% 40% 50% 50%` 仅手绘团块备用
- 阴影只用实心彩影：卡片 `5px 5px 0 黄` → hover `8px 8px 0 红`；按钮 `4px 4px 0 红`
- 容器 `min(1080px, 100% - 48px)`；区块间距 96（≤680：64）；卡内边距 32（≤680：26 24）
- 动效：组件 `150ms linear`；输入框 `200ms`；`prefers-reduced-motion` 全局压到 .01ms

## 组件规格

| 组件 | 类名 | 规格 | 状态 |
|---|---|---|---|
| 涂鸦按钮 | `.btn-doodle` `--sm` `--soft` `.btn-icon` | 奶白底、2px 虚线墨框、2px 圆角、Baloo 800 18、大写 .12em、12×24、红影 4px | hover 墨黑底奶白字、青影 6px、`translate(-1px,-4px) rotate(1deg)`；active `translate(3px,3px) scale(.98) rotate(0)`、影 none；`--sm` 14px 10×18 影 3px；`--soft` 黄影 3px |
| 输入框 | `.composer` `.field` | 奶白底、2px 虚线、2px 圆角、12×16、16px、占位符墨黑 30% | focus 描边转红 + `2px 2px 0 黄`，不改盒尺寸 |
| 标签 | `.tags` `.tag` `.tag--hit` | 2px 虚线、Nunito 600 14、3×10、`#` 前缀 | hover 黄底 + 墨影 2px + `translate(-1px,-1px) rotate(-2deg)`；`--hit` 常亮黄 |
| 筛选 | `.tabs` `.tab` `.tab.is-on` | Baloo 600 15、6×14、计数用 `<i>` | hover 黄底墨影 3px；选中墨黑底奶白字青影 3px；active 下压去影 |
| 印章 | `.stamp` `--red` `--teal` `--olive` `--ink` | Baloo 600 14、.12em、4×10、2px 虚线、`rotate(-4deg)`；每顿 1 枚 | 静态 |
| 记录卡 | `.note-card` `--tilt` | 奶油底、3px 虚线、2px 圆角、`--card-padding`、黄影 5px、`rotate(var(--tilt))` ±2° | hover `translateY(-4px) rotate(-1deg)`、红影 8px |
| 卡标题 | `.card-title` `.card-title__text` `--sub` | 32/800/1.22；副标题 24/600 | 默认 `skewX(-3deg)`，随卡 hover 归零 |
| 餐次 | `.meal` `--breakfast` `--lunch` `--dinner` `--snack` | Baloo 600 13、.12em、2px 虚线、`rotate(-2deg)`、底青 55% / 黄 75% / 红 50% / 橄榄 30% | 静态 |
| 地点 | `.card-place` `.icon-pin` | Nunito 600 15、红定位钉 18px、文案「范围 · 店名」 | 静态 |
| 图片 | `.photo-grid` `.tile` `.tile__img` `.polaroid__photo` | 3 列、gap 8、1:1、2px 虚线、占位底黄 .36 / 青 .32 / 红 .28 / 橄榄 .14、涂鸦占位宽 66% | 静态；0 图不渲染、1 图换 `.polaroid`、2–9 图九宫格 |
| 卡脚 | `.card-foot` `.link-btn` | 2px 虚线分隔；左印章右操作（改一下 / 删掉）、Nunito 600 14 虚线下划线 | hover 黄底、`translateY(-1px)` |
| 胶带 | `.tape` `--tr` `--tl` `--hero` `--polaroid` | 96×24（便签上 80–84）、黄 80%、两端锯齿、-4°、压边框 4px、`z-index:2`、不承载交互 | 静态；每卡 ≤1 条 |
| 拍立得 | `.polaroid` `.polaroid__img` | 200px、白边 12、1:1 图框、底部标题、黄影 5px、`rotate(3deg)` | hover 回正上浮、红影 8px |
| 图钉 / 回形针 | `.tack` `.clip` `.widget__clip` | 黄钉 26px；回形针 19×34、`rotate(12deg)` 别在上沿 | 静态 |
| 强调标记 | `.hl` `.scribble__line` `.circled__ring` | 高亮黄硬底；下划线单周期波浪、描边 3、宽 106%、下压 9px、非缩放描边；圈注开口椭圆、描边 3 红、`rotate(-6deg)` | 下划线每页 ≤1；圈注全页仅 1 处（本月小结数字） |
| 侧栏卡 | `.widget` `.stat-big` `.stat-list` `.place-list` `.tags--cloud` | 复用 `.note-card`，padding 28 28 30；数字 44/800；行间虚线 2px（墨 .22）；标签云 12/14/16/18 | hover 同卡片；标签云底黄 / 青轮换 |

## 记录卡装配

| 顺序 | 字段 | 元素 | 规则 |
|---|---|---|---|
| 1 | 餐次 + 时间 | `.meal` + `time.card-time` | 必填；`time` 带 `datetime` |
| 2 | 名称 | `.card-title__text` | 必填；可加 `.scribble` 下划线（全页 ≤1） |
| 3 | 地点 | `.card-place` | 必填；无店名写「家里 · 自己做的」 |
| 4 | 标签 | `.card-tags .tag` | 0–n 个，`#` 前缀，每个标签一条链接 |
| 5 | 随记 | `.card-text` | 可选；`.hl` 每卡 ≤1 |
| 6 | 图片 | `.photo-grid` / `.polaroid` | 0 张不渲染；1 张拍立得；2–9 张九宫格（3 列） |
| 7 | 印章 + 操作 | `.card-foot` | 四选一印章或不盖；改一下 / 删掉仅对有权限的登录用户输出 |

数据侧（已落地）：记录 = 自定义文章类型 `kuaieat_record`（标题 = 名称，正文 = 随记，发布时间 = 时间，归档 `/records/`）；餐次 = `kuaieat_meal`（早餐 breakfast / 午餐 lunch / 晚餐 dinner / 加餐 snack）；地点 = `kuaieat_place`（可层级，显示为「上级 · 下级」）；多标签 = `post_tag`；印章 = `_kuaieat_stamp`（`shuang` `haixing` `qingdan` `leile`，可空）；图片 = `_kuaieat_photos`（附件 ID 数组，最多 9）。随手记按当前时段自动归餐次（5–10 早餐、11–14 午餐、17–21 晚餐、其余加餐）。

## 布局

- 首页：吸顶顶栏 → 快速记录条（`.composer`）→ 主列 2/3 记录卡 + 副列 1/3 侧栏卡（本月小结 / 常去的地方 / 常吃的标签）→ 页脚
- 记录卡单列往下排，`--tilt` 取 ±0.6–2°；同屏带旋转的卡 ≤3 张；侧栏卡 3 列
- 页面上限 1080px，容器左右留白 24px

| 断点 | 变化 |
|---|---|
| >960 | 主副两列；记录卡 / 侧栏卡 3 列 |
| ≤960 | 记录卡 / 侧栏卡 2 列 |
| ≤880 | 头部、面板、布局线框单列 |
| ≤760 | 顶栏只留品牌与「记一笔」 |
| ≤680 | 区块间距 64；记录卡 / 侧栏卡单列；卡内边距 26 24；标题与按钮收紧 |
| ≤420 | 记录卡标题 28px；按钮 16px |

## 禁止项

- 不用实线边框、灰色模糊阴影、渐变、等宽字体、大圆角、写实摄影
- 描边一律虚线 2–3px；阴影一律实心彩影；装饰只用胶带、图钉、回形针、拍立得、涂鸦
- 强调稀缺：下划线每页 ≤1、圈注全页 1 处、胶带每卡 ≤1、印章每顿 1 枚
- CSS 不写注释；仅多步骤联动逻辑写必要的短注释

## 可访问性

- `:focus-visible { outline: 3px dashed 青; outline-offset: 3px }`；输入框聚焦用自身红框 + 黄影
- 装饰 SVG、胶带加 `aria-hidden="true"` 且 `pointer-events: none`
- 动效 150ms linear；`prefers-reduced-motion` 关闭过渡与平滑滚动
- 图片区用 `role="group"` + `aria-label` 标注张数；按钮一律 `type="button"`

## 复用约定

1. 新模板先查 `sample.html` 与 `assets/css/components.css` 已有类，优先复用；新增类按 `block__element--modifier` 命名
2. 颜色、字号、间距只取 `tokens.css`；新增令牌先改本文件、`tokens.css` 与 `sample.html`
3. 样式按归属落文件：变量 `tokens.css`、基础与容器 `base.css`、组件 `components.css`、页面骨架与断点 `layout.css`、后台 `admin.css`；样板专用类（`.panel*` `.state*` `.wire*` `.swatch*` `.type-list*` `.deco-sample`）不进主题
4. Sprite 在 `template-parts/sprite.php`，由 `header.php` 输出：食物 `#d-noodle #d-egg #d-dumpling #d-rice #d-tea #d-chili #d-fish #d-cake #d-toast #d-coffee #d-veg #d-orange`，图标 `#i-pin #i-tack #i-clip`
5. 改完按项目现有脚本检查，只汇报实际运行的检查项

## 未定 / 未验证

- 未执行浏览器测试；PHP 只做了 `php -l` 语法检查，前台交互与断点待上站核对
- 已覆盖空列表、随手记提交中（按钮禁用）、提交失败（行内提示）；评论样式未定义
- 正文样式只覆盖段落、链接、列表、引用、图片；块编辑器其余区块随首个实际使用补齐
- 多图排序沿用选择顺序，暂不支持拖拽重排
