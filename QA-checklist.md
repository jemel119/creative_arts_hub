# QA Checklist
1. Explain how your HTML files are organized and how they interact. Identify where structure, navigation, content sections, and footer are each handled across your file set.
2. Walk through one complete interaction cycle: a user action (click, hover, focus) and the CSS-driven visual response, naming the exact selectors and properties involved.
3. How does your color system work? Walk through your CSS custom property declarations — which values are design tokens, and how does component consistency depend on them?
4. How did you ensure your site is accessible to screen reader users? Name at least three specific HTML and ARIA techniques you applied and explain the problem each one solves.
5. How does your heading hierarchy (h1–h6) support both SEO and screen reader navigation? Show your document outline and explain any non-obvious decisions you made about heading order.
6. Walk through one complex CSS layout region. Explain the container rules, child alignment behavior, and how it collapses or reflows at smaller viewports. Show it live in the browser.
7. What did your sprint review or retrospective reveal about your team's process? Name one practice that helped and one thing you would change if you ran Project 1 again.
8. How did you use GitHub Issues, Projects, or Pull Requests to manage the work? Show one example of how a PR review improved the quality of the final delivered code.
9. Describe each team member’s primary responsibilities. How did you divide the PHP back-end logic, HTML structure, and CSS styling work to minimize merge conflicts and maximize parallel progress?
10. How did you separate concerns — PHP logic, HTML structure, CSS styling, and image assets — across your files? Where did that discipline break down and why?
11. Describe how your planning documents (wireframes, site maps, style guides, sprint notes) connect to your final delivered code. Show one planning artifact and point to the specific implementation it influenced.

12.  D1. Full Feature Trace
Walk through one complete feature end-to-end: from the PHP back-end (array data, $_POST form processing, or $_SESSION state) through the HTML markup to the final CSS-styled browser output. Identify every file, function, and selector involved at each layer. Example: a PHP-array-driven product catalog rendered with foreach — show the PHP array, the rendered HTML output, the CSS Grid styling, and the live browser display at two viewport widths. Or trace a form submission: $_POST validation → sanitized output → success/error state rendered with CSS.

D2. Bug Discovery & Fix
Present one bug your team introduced and fixed during the Project 1 sprint. Show the related Git commit(s). Explain the root cause — for example: a CSS specificity conflict overriding a component style, a broken flexbox alignment at a specific viewport, a missing alt attribute failing an accessibility check, or an overlapping z-index hiding interactive content — and describe precisely how the fix changed the rendered or semantic behavior of the page.

D3. Architecture Trade-off
Compare two implementation approaches your team seriously considered for Project 1. Examples: PHP include() for shared components vs. copy-pasted HTML across pages; PHP array + foreach vs. hard-coded HTML items; $_SESSION vs. URL parameters for passing data between pages; CSS Grid vs. flexbox for a key layout region; CSS custom properties vs. utility classes for theming; a single stylesheet vs. component-partitioned files. Use your actual project constraints — timeline, team size, PHP server requirements, maintainability goals — to justify your final choice and explicitly name the one trade-off you accepted by going that route.

D4. Accessibility & Edge Case
Demonstrate how your site handles an accessibility or display edge case. Examples: keyboard-only navigation reaching every interactive element in the correct tab order; a screen reader correctly announcing a modal, dynamic region, or icon-only button; your layout holding up with very long content or missing images; your color palette passing contrast checks in a simulated high-contrast or forced-colors mode. Show where you caught the issue, how you resolved it, and how the user experience is protected without breaking the overall design intent.

D5. Fragile Area & Refactor Plan
Identify one fragile area in your Project 1 codebase. Examples: a deeply nested CSS selector chain that breaks under small HTML restructuring; a layout that depends on a fixed pixel value and fails at unexpected viewport sizes; a component tightly coupled to a specific parent structure; markup that is semantically ambiguous and hard to maintain. Propose a concrete refactor plan: list the specific steps, state the expected impact on maintainability or performance, and describe how you would verify that the refactor did not introduce visual or accessibility regressions.