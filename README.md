# moodle-qtype_logiclab

**Website:** [LogicLab on CodeLab Edu](https://codelabedu.com/logic-circuit-simulator-moodle) · [playground](https://codelabedu.com/play-logiclab) · [free question packs](https://codelabedu.com/packs)

LogicLab question type: the student builds, completes or repairs a digital logic circuit and the **server** grades it.
Part of the LogicLab family (`filter_logiclab`, `tiny_logiclab`, `qtype_logiclab`).

- The answer is only the circuit JSON (`logiclab-v1`). `classes/local/verifier.php` parses it, restores what the teacher locked,
  runs the checks on a PHP port of the browser simulator and recomputes the grade, so a forged answer cannot raise it.
- Checks (weighted, partial credit): `truth_table`, `boolean_expr`, `sequential_vectors`, `max_gates`, `max_depth`,
  `allowed_gates`, `forbidden_gates`, `no_floating_inputs`.
- The editing form has a builder: circuit board with locking, allowed components, and a test builder that creates checks
  from a Boolean expression such as `S = A ^ B; C = A & B`, from the circuit on the board, or from structural rules.

The normative semantics are `docs/SEMANTICS.md` in `moodle-filter_logiclab`. `tests/fixtures/golden/` is a copy of that plugin's
golden corpus; refresh it with `cp -r ../moodle-filter_logiclab/tests/fixtures/golden tests/fixtures/` whenever the corpus changes.

Tests without Moodle: `php tests/golden_cli.php tests/fixtures/golden` and `php tests/verifier_cli.php`. With Moodle PHPUnit:
suite `qtype_logiclab_testsuite`. The Moodle CI job runs when the repository variable `LOGICLAB_MOODLE_CI` is `true`
(set it when `filter_logiclab` is public).

## Support the project

This plugin is free and open source, and every feature in it stays free. If it is useful in your teaching, you can support its development:

- [Sponsor on GitHub](https://github.com/sponsors/blagojevicboban)
- [Donate via PayPal](https://paypal.me/blagojevicboban)

A donation is voluntary. It does not unlock features or buy support. Bug reports and ideas are just as welcome in the issue tracker of this repository.
