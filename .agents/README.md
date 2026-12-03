# `.agents/`: Aturan untuk AI Agent

- `architecture/`: prinsip desain (DDD, Clean Architecture, SOLID, DRY/KISS/YAGNI, modular, CQS, pattern, clean code, checklist).
- `rules/`: aturan wajib (`coding-standards`, `data-safety`, `security`) dengan `trigger: always_on`.
- `AGENTS.md` di root adalah pintu masuk yang merujuk ke semuanya.

- `skills/`: skill siap pakai, satu folder per skill dengan `SKILL.md` (frontmatter `name` dan `description`):
  - `ponytail`: mode senior dev "malas", perubahan sekecil mungkin yang tetap lengkap.
  - `karpathy-guidelines`: Think Before Coding, Simplicity First, Surgical Changes, Goal-Driven Execution.
  - Kumpulan **superpowers** (workflow terstruktur): `using-superpowers`, `brainstorming`, `writing-plans`, `executing-plans`, `test-driven-development`, `systematic-debugging`, `verification-before-completion`, `requesting-code-review`, `receiving-code-review`, `subagent-driven-development`, `dispatching-parallel-agents`, `using-git-worktrees`, `finishing-a-development-branch`, `writing-skills`, `diagnosing-superpowers`.

`install.ps1` menyalin `skills/` sesuai `-SkillsFor`: ke `.claude/skills/` (dibaca Claude Code) dan/atau `.agents/skills/` (dibaca Antigravity); default keduanya. **Edit skill di kit (`.agents/skills`), lalu jalankan ulang install dengan `-Force`**; jangan edit salinan `.claude/skills` langsung.

Sumber skill: `C:\agent-skills`. Tambahkan skill proyek sendiri di `skills/<nama>/SKILL.md`.
