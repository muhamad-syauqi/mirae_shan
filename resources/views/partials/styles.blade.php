<style>
  :root {
    --y: #ffc800;
    --ink: #1a1a1a;
    --text: #2b2f33;
    --muted: #6c757d;
    --line: #e2e2e2;
    --atext: #8a6500;
    --green: #0a7d2c;
  }

  * {
    box-sizing: border-box;
  }

  body {
    margin: 0;
    font-family: Inter, system-ui, -apple-system, "Segoe UI", Roboto, sans-serif;
    color: var(--text);
    background: #fff;
    line-height: 1.5;
  }

  h1, h2, h3 {
    margin: 0;
  }

  a {
    color: inherit;
  }

  .shell {
    display: grid;
    grid-template-columns: 260px 1fr;
    min-height: 100vh;
  }

  .side {
    padding: 20px 18px;
  }

  .logo {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 42px;
    height: 42px;
    margin-bottom: 34px;
    border-radius: 6px;
    background: var(--ink);
    color: var(--y);
    font-weight: 800;
    text-decoration: none;
  }

  .side h6 {
    margin: 22px 0 8px 16px;
    font-size: .75rem;
    letter-spacing: .08em;
    color: #444;
  }

  .nav {
    display: flex;
    align-items: center;
    gap: 14px;
    padding: 12px 16px;
    border-radius: 10px;
    color: #333;
    text-decoration: none;
    background: none;
    border: 0;
    font: inherit;
    width: 100%;
    cursor: pointer;
    text-align: left;
  }

  .nav.on {
    background: var(--y);
    color: var(--ink);
  }

  svg {
    width: 22px;
    height: 22px;
    stroke: currentColor;
    fill: none;
    stroke-width: 1.6;
    stroke-linecap: round;
    stroke-linejoin: round;
  }

  .main {
    min-width: 0;
    padding: 20px 28px 70px;
  }

  .head {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 26px;
  }

  .head h1 {
    font-size: 1.6rem;
    font-weight: 400;
  }

  .head .sub {
    color: var(--muted);
    font-size: .9rem;
  }

  .acct {
    display: flex;
    align-items: center;
    gap: 10px;
    color: #333;
  }

  .avatar {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 40px;
    height: 40px;
    border-radius: 50%;
    background: var(--ink);
    color: #fff;
  }

  .wrap {
    max-width: 900px;
    margin: 0 auto;
  }

  .btn, button.btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    padding: 11px 20px;
    border: 1px solid var(--y);
    border-radius: 12px;
    background: var(--y);
    color: var(--ink);
    font: inherit;
    font-weight: 500;
    text-decoration: none;
    cursor: pointer;
  }

  .btn.ghost {
    background: #fff;
    color: var(--atext);
  }

  .btn.green {
    background: var(--green);
    border-color: var(--green);
    color: #fff;
  }

  .btn.red {
    background: #fff;
    border-color: #e4a5a1;
    color: #b3261e;
  }

  .btn.sm {
    padding: 5px 12px;
    font-size: .82rem;
    border-radius: 8px;
  }

  .btn[disabled] {
    opacity: .45;
    cursor: default;
  }

  .card {
    background: #fff;
    border: 1px solid var(--line);
    border-radius: 12px;
    overflow: hidden;
  }

  .card > .ch {
    padding: 14px 18px;
    background: #f7f7f7;
    border-bottom: 1px solid var(--line);
    font-size: 1rem;
  }

  .card > .cb {
    padding: 18px;
  }

  .card > .cf {
    display: flex;
    gap: 10px;
    padding: 14px 18px;
    border-top: 1px solid var(--line);
  }

  .card > .cf > * {
    flex: 1;
  }

  .card.y {
    border-color: var(--y);
  }

  .grid3 {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 12px;
    margin-bottom: 12px;
  }

  .grid2 {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 16px;
  }

  @media (max-width: 860px) {
    .shell {
      grid-template-columns: 1fr;
    }

    .side {
      display: flex;
      flex-wrap: wrap;
      gap: 4px;
      padding: 10px 12px;
      border-bottom: 1px solid var(--line);
    }

    .side h6, .logo {
      display: none;
    }

    .nav {
      width: auto;
      padding: 8px 12px;
    }

    .main {
      padding: 16px 14px 60px;
    }

    .grid3, .grid2 {
      grid-template-columns: 1fr;
    }
  }

  .flash {
    margin-bottom: 14px;
    padding: 10px 14px;
    border-radius: 10px;
    background: #e6f4ea;
    color: #17562a;
  }

  .flash.err {
    background: #fde8e8;
    color: #8a1c1c;
  }

  .muted {
    color: var(--muted);
    font-size: .9rem;
  }

  label {
    display: block;
    margin-top: 12px;
    font-size: .85rem;
    color: var(--muted);
  }

  input, select, textarea {
    width: 100%;
    margin-top: 4px;
    padding: 11px 13px;
    border: 1px solid #d0d0d0;
    border-radius: 12px;
    background: #fff;
    font: inherit;
    color: var(--text);
  }

  input[type=color] {
    height: 44px;
    padding: 3px;
  }

  input[type=checkbox], input[type=radio] {
    width: auto;
    margin: 0;
  }

  textarea {
    min-height: 90px;
  }

  input:focus-visible,
  select:focus-visible,
  textarea:focus-visible,
  .btn:focus-visible {
    outline: 3px solid rgba(255, 200, 0, .55);
    outline-offset: 2px;
  }

  .f2 {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 0 14px;
  }

  @media (max-width: 620px) {
    .f2 {
      grid-template-columns: 1fr;
    }
  }

  .row {
    display: flex;
    gap: 8px;
    flex-wrap: wrap;
    align-items: center;
  }

  .between {
    justify-content: space-between;
  }

  dialog {
    width: min(480px, 92vw);
    padding: 20px;
    border: 1px solid var(--line);
    border-radius: 16px;
  }

  dialog::backdrop {
    background: rgba(20, 20, 20, .5);
  }

  dialog h3 {
    font-size: 1.1rem;
    font-weight: 500;
    margin-bottom: 6px;
  }

  .tag {
    display: inline-block;
    padding: 2px 10px;
    border-radius: 99px;
    color: #fff;
    font-size: .72rem;
    font-weight: 600;
  }

  .Reguler {
    background: #6b7c4b;
  }

  .VIP {
    background: #c0586f;
  }

  .VVIP {
    background: #7b2d45;
  }

  .copy {
    padding: 8px 10px;
    border-radius: 8px;
    background: #f4f4f4;
    font-family: ui-monospace, monospace;
    font-size: .82rem;
    word-break: break-all;
  }
</style>