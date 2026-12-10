<style>
    .admin { padding-top: 40px; }
    .admin-head { display: flex; justify-content: space-between; align-items: center; gap: 16px; flex-wrap: wrap; margin-bottom: 24px; }
    .admin-head h1 { font-size: clamp(1.8rem, 4vw, 2.4rem); color: var(--rose-dark); }
    .btn-sm { padding: 7px 16px; font-size: .92rem; box-shadow: none !important; border: 0; cursor: pointer; font-family: inherit; }
    .btn-danger { background: #fde4ea; color: #b3173f; }
    .btn-danger:hover { background: #fbcfd9; }
    .flash { background: #e6f7ec; color: #1f6b3a; padding: 12px 18px; border-radius: 14px; margin-bottom: 18px; font-weight: 700; }

    .search { display: flex; gap: 10px; margin-bottom: 20px; flex-wrap: wrap; }
    .search input { flex: 1; min-width: 200px; padding: 10px 16px; border: 2px solid var(--blush); border-radius: 999px; font: inherit; background: #fff; }
    .search input:focus { outline: none; border-color: var(--rose); }

    .table-wrap { overflow-x: auto; background: #fff; border: 2px solid var(--blush); border-radius: 24px; }
    table { width: 100%; border-collapse: collapse; min-width: 640px; }
    th, td { text-align: left; padding: 14px 18px; border-bottom: 1px solid var(--blush); vertical-align: middle; }
    th { background: var(--cream); color: var(--plum-soft); font-weight: 700; }
    tr:last-child td { border-bottom: 0; }
    .actions { display: flex; gap: 8px; }
    .thumb { width: 56px; height: 56px; border-radius: 14px; object-fit: cover; background: var(--blush); display: grid; place-items: center; font-size: 1.6rem; }
    .thumb.lg { width: 120px; height: 120px; border-radius: 20px; font-size: 3rem; }
    .badge { display: inline-block; padding: 3px 12px; border-radius: 999px; font-size: .85rem; font-weight: 700; background: var(--blush); color: var(--rose-dark); }
    .badge.ok { background: #e6f7ec; color: #1f6b3a; }
    .badge.no { background: #fde4ea; color: #b3173f; }
    .empty-row { text-align: center; color: var(--plum-soft); padding: 36px; }

    .pagination { display: flex; justify-content: center; gap: 8px; list-style: none; flex-wrap: wrap; margin-top: 22px; }
    .page-link { display: block; padding: 8px 16px; border-radius: 999px; background: #fff; border: 2px solid var(--blush); color: var(--rose-dark); font-weight: 700; }
    a.page-link:hover { background: var(--blush); }
    .page-item.active .page-link { background: var(--rose); border-color: var(--rose); color: #fff; }
    .page-item.disabled .page-link { opacity: .4; }

    .form-card { background: #fff; border: 2px solid var(--blush); border-radius: 28px; padding: 30px; max-width: 640px; }
    .field { margin-bottom: 18px; }
    .field label { display: block; font-weight: 700; margin-bottom: 6px; }
    .field input, .field select, .field textarea { width: 100%; padding: 12px 16px; border: 2px solid var(--blush); border-radius: 14px; font: inherit; background: var(--cream); }
    .field input:focus, .field select:focus, .field textarea:focus { outline: none; border-color: var(--rose); }
    .field textarea { min-height: 110px; resize: vertical; }
    .field .hint { color: var(--plum-soft); font-size: .9rem; margin-top: 4px; }
    .error { color: #c0213f; font-size: .92rem; margin-top: 6px; }
    .row2 { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; }
    .form-actions { display: flex; gap: 12px; flex-wrap: wrap; margin-top: 8px; }

    .stats { display: grid; grid-template-columns: repeat(auto-fit, minmax(190px, 1fr)); gap: 18px; margin-bottom: 28px; }
    .stat { background: #fff; border: 2px solid var(--blush); border-radius: 24px; padding: 22px; }
    .stat .num { font-family: 'Baloo 2', sans-serif; font-size: 2.6rem; font-weight: 800; color: var(--rose-dark); line-height: 1; }
    .stat .lbl { color: var(--plum-soft); margin-top: 6px; font-weight: 700; }
    .manage { display: flex; gap: 12px; flex-wrap: wrap; }

    @media (max-width: 600px) { .row2 { grid-template-columns: 1fr; } }
</style>
