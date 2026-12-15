# 快吃 kuaieat · 手绘涂鸦风规范

个人饮食手账 WordPress 主题：记录吃了什么、在哪儿吃、多标签、随记与 0–9 张图，文字优先；不做探店，不做减脂计划。

## 目录

| 路径 | 用途 |
|---|---|
| `style/STYLE.md` | 唯一规范入口，令牌与组件规格以本文件为准 |
| `style/sample.html` | 样板页，自包含可离线打开；类名、状态、数值的最终示例 |
| `assets/css/` | `tokens` 变量 → `base` 基础 → `components` 组件 → `layout` 版式；`modal.css` 发布弹窗（前台）；`admin.css` 后台元框 |
| `assets/js/` | `app.js` 前台通用（删前确认）；`photos.js` 外链图片组件（添加、删除、拖拽排序，后台元框与前台弹窗共用）；`publish.js` 前台弹窗（发布、拉取并编辑、删除） |
| `inc/` | `setup` 支持、查询与伪静态规则版本刷新；`post-types` 内容模型；`meta` 元框与保存；`template-tags` 助手；`front-actions` 前台动作（随手记 / 发布与编辑 / 拉取单条 / 删掉）；`enqueue` 资源 |
| `template-parts/` | `sprite` 涂鸦符号、`record-card` 记录卡、`composer` 随手记、`publish-modal` 发布弹窗、`feed-loop` 列表、`sidebar` 侧栏卡、`records-layout` 归档版式 |

改动顺序：先改本文件 → 同步 `sample.html` → 再改主题代码。

## 令牌

### 颜色

| 名称 | 值 | 变量 | 用途 |
|---|---|---|---|
| 墨黑 Ink | `#2c2c2c` | `--color-ink` | 虚线边框、正文、标题 |
| 奶白 Cream | `#fffef5` | `--color-cream` | 页面与卡片底色（同色，靠虚线与彩影分层） |
| 标记红 | `#ff6b6b` | `--color-marker-red` | 按钮默认影、卡片 hover 影、地点钉、圈注、聚焦描边 |
| 标记青 | `#4ecdc4` | `--color-marker-teal` | hover 影、焦点框、下划线、链接与分类底（色 1） |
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
| label | display | 600 | 13–14 / 1.35 | .12em 大写 | `.eyebrow` `.kind` `.stamp` `.mini-label` |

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
| 筛选 | `.tabs` `.tab` `.tab.is-on` | Baloo 600 15、6×14、不显示计数 | hover 黄底墨影 3px；选中墨黑底奶白字青影 3px；active 下压去影 |
| 印章 | `.stamp` `--red` `--teal` `--olive` `--ink` | Baloo 600 14、.12em、4×10、2px 虚线、`rotate(-4deg)`；每条 1 枚 | 静态 |
| 记录卡 | `.note-card` `--tilt` | 奶油底、3px 虚线、2px 圆角、`--card-padding`、黄影 5px、`rotate(var(--tilt))` ±2° | hover `translateY(-4px) rotate(-1deg)`、红影 8px |
| 卡标题 | `.card-title` `.card-title__text` `--sub` | 32/800/1.22；副标题 24/600 | 默认 `skewX(-3deg)`，随卡 hover 归零 |
| 分类标签 | `.kind` `--1` `--2` `--3` `--4` | Baloo 600 13、.12em、2px 虚线、`rotate(-2deg)`、底色按 `term_id % 4` 取青 55% / 黄 75% / 红 50% / 橄榄 30% | 静态；无分类时不渲染 |
| 地点 | `.card-place` `.icon-pin` | Nunito 600 15、红定位钉 18px、文案「地点 · 店铺/补充」；两个字段都可省略，都空时不渲染 | 静态 |
| 图片 | `.photo-grid` `.tile` `.tile__img` `.polaroid__photo` | 3 列、gap 8、1:1、2px 虚线、占位底黄 .36 / 青 .32 / 红 .28 / 橄榄 .14、涂鸦占位宽 66% | 静态；0 图不渲染、1 图换 `.polaroid`、2–9 图九宫格 |
| 卡脚 | `.card-foot` `.link-btn` | 2px 虚线分隔；左印章右操作（只显示「改一下」，点击打开前台弹窗编辑；删掉收进弹窗）、Nunito 600 14 虚线下划线 | hover 黄底、`translateY(-1px)` |
| 胶带 | `.tape` `--tr` `--tl` `--hero` `--polaroid` | 96×24（便签上 80–84）、黄 80%、两端锯齿、-4°、压边框 4px、`z-index:2`、不承载交互 | 静态；每卡 ≤1 条 |
| 拍立得 | `.polaroid` `.polaroid__img` | 200px、白边 12、1:1 图框、底部标题、黄影 5px、`rotate(3deg)` | hover 回正上浮、红影 8px |
| 图钉 / 回形针 | `.tack` `.clip` `.widget__clip` | 黄钉 26px；回形针 19×34、`rotate(12deg)` 别在上沿 | 静态 |
| 强调标记 | `.hl` `.scribble__line` `.circled__ring` | 高亮黄硬底；下划线单周期波浪、描边 3、宽 106%、下压 9px、非缩放描边；圈注开口椭圆、描边 3 红、`rotate(-6deg)` | 下划线每页 ≤1；圈注全页仅 1 处（这个月数字） |
| 侧栏卡 | `.widget` `.stat-big` `.stat-list` `.place-list` `.tags--cloud` | 复用 `.note-card`，padding 28 28 30；数字 44/800；行间虚线 2px（墨 .22）；标签云统一字号，轮流旋转与换底 | hover 同卡片；地点列表只列最近条目，不带次数 |
| 发布弹窗 | `.modal` `.modal__scroll` `.publish-form` `.publish-field` `.stamp-picker` `.publish-photos` `.publish-foot` | 原生 `<dialog>`：宽 min(680px, 100% - 32px)、3px 虚线、黄影 8px、顶部居中胶带；表单两列（≤560 单列），字段复用 `.field`，地点分「地点」「店铺 / 补充」两格，图片只填外链（最多 9 张、可拖拽排序），印章用 `.stamp` + 选中描青框 | `::backdrop` 墨黑 55%；点遮罩、×、Esc、「先不记」关闭；发布与编辑共用，编辑时预填并显示「删掉这条」（二次确认）；提交中禁用按钮，失败行内红底提示 |

## 记录卡装配

| 顺序 | 字段 | 元素 | 规则 |
|---|---|---|---|
| 1 | 分类 + 时间 | `.kind` + `time.card-time` | 分类取 WordPress 分类（`category`）第一个词条，无则省略；`time` 带 `datetime` |
| 2 | 名称 | `.card-title__text` | 必填；可加 `.scribble` 下划线（全页 ≤1） |
| 3 | 地点 | `.card-place` | 「地点」+「店铺 / 补充」两个字段，后者选填；拼成「地点 · 补充」，都空则省略 |
| 4 | 标签 | `.card-tags .tag` | 0–n 个，`#` 前缀，每个标签一条链接 |
| 5 | 随记 | `.card-text` | 可选；`.hl` 每卡 ≤1 |
| 6 | 图片 | `.photo-grid` / `.polaroid` | 外链 URL 数组；0 张不渲染；1 张拍立得；2–9 张九宫格（3 列），顺序可在弹窗内拖拽调整 |
| 7 | 印章 + 操作 | `.card-foot` | 四选一印章或不盖；只显示「改一下」（仅对有权限的登录用户），点击拉取前台弹窗编辑；「删掉这条」只放在弹窗里 |

数据侧（已落地）：记录 = 自定义文章类型 `kuaieat_record`（标题 = 名称，正文 = 随记，发布时间 = 时间，归档 `/records/`）；分类 = WordPress 内置 `category`（与文章共用，不预设词条；首页/归档筛选条只列已有记录用到的分类，不显示计数；归档 `/category/xx/` 同时包含文章与记录）；多标签 = `post_tag`；地点 = 文章元数据 `_kuaieat_place`（地点）与 `_kuaieat_place_extra`（店铺 / 补充），不再注册地点分类法，不自动记住、补全或归档地点，搜索会同时匹配这两个字段；印章 = `_kuaieat_stamp`（`shuang` `haixing` `qingdan` `leile`，可空）；图片 = `_kuaieat_photos`（外链 URL 数组，最多 9，只接受 http/https，不依赖媒体库与附件）。随手记只写标题与时间，不自动挂分类或地点；前台「改一下」通过 `wp_ajax_kuaieat_get_record` 拉取并预填弹窗，保存走同一个发布接口（带 `record_id`）。

## 布局

- 首页：吸顶顶栏 → 快速记录条（`.composer`）→ 记录流 + 侧栏卡（本月 / 最近去的 / 标签）→ 页脚
- 顶栏与空列表的「记一笔」：有脚本时 `data-publish-open` 打开发布弹窗（名称 / 地点 / 店铺补充 / 分类 / 标签 / 随记 / 外链图片 / 印章），无脚本时仍是指向编辑页的链接；访客指向登录页
- 卡片与单条页的「改一下」：`data-edit-record` 拉取记录并预填同一个前台弹窗，保存更新原记录；弹窗内的「删掉这条」带二次确认，卡片上不再显示删掉
- 每页 12 条；首页（含第 2 页起）主查询直接取记录，分页 `/page/2/`；归档 `/records/page/2/`
- 伪静态：记录 `/records/`、单条 `/records/名称/`、分类 `/category/名称/`、标签 `/tag/名称/`；主题版本变化时自动刷新重写规则（`kuaieat_rewrite_version`）；切换伪静态后如遇 404，到「设置 → 固定链接」保存一次即可生成 `.htaccess`
- 桌面端记录流 2 列：无图记录占 1 列（一行 2 条）；带图记录（`.feed-card--wide`）独占整行，横版文字在左、图片在右；≤680 全部收成单列，带图卡改为文字在上、图片在下
- 卡片 `--tilt` 取 ±0.6–2°；同屏带旋转的卡 ≤3 张
- 页面上限 1080px，容器左右留白 24px

| 断点 | 变化 |
|---|---|
| >960 | 首页主副两列（主列 1fr + 侧栏 308px）；记录流 2 列（带图横版通栏）；侧栏 3 张竖排 |
| ≤960 | 主列与侧栏上下排；侧栏 3 列 |
| ≤880 | 头部单列 |
| ≤760 | 顶栏只留品牌与「记一笔」 |
| ≤680 | 区块间距 64；记录流单列，带图卡改纵向（文字上、图片下）；侧栏单列；卡内边距 26 24；标题与按钮收紧 |
| ≤420 | 记录卡标题 28px；按钮 16px |

## 禁止项

- 不用实线边框、灰色模糊阴影、渐变、等宽字体、大圆角、写实摄影
- 描边一律虚线 2–3px；阴影一律实心彩影；装饰只用胶带、图钉、回形针、拍立得、涂鸦
- 强调稀缺：下划线每页 ≤1、圈注全页 1 处、胶带每卡 ≤1、印章每条 1 枚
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

- 未执行浏览器自动化测试；本轮用测试站 + wp-cli/curl 核对发布、编辑更新、删除、外链图片存取与渲染，以及旧媒体库资源不再加载
- 弹窗内的外链输入校验、拖拽排序与真实浏览器渲染待手动核对
- 已覆盖空列表、随手记提交中（按钮禁用）、发布失败（行内提示）；评论样式未定义
- 正文样式只覆盖段落、链接、列表、引用、图片；块编辑器其余区块随首个实际使用补齐
- 图片只支持外链 URL，不接媒体库、不支持本地上传；发布弹窗一次只挂一个分类；地点为自由文本（地点 + 店铺 / 补充），不复用也不提供归档
