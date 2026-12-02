# moodle-qtype_logiclab

Part of the LogicLab family (`filter_logiclab`, `tiny_logiclab`, `qtype_logiclab`). Not a complete plugin yet:
phase 1 contains only the PHP simulator of the verifier (`classes/local/`), the mirror of the JavaScript engine in
`moodle-filter_logiclab`. The question type itself comes in phase 3.

The normative semantics are `docs/SEMANTICS.md` in `moodle-filter_logiclab`. `tests/fixtures/golden/` is a copy of
that plugin's golden corpus; refresh it with `cp -r ../moodle-filter_logiclab/tests/fixtures/golden tests/fixtures/`
whenever the corpus changes (both repos change in the same step). Run the parity check with
`php tests/golden_cli.php tests/fixtures/golden`.
