perf(helpers): look up a structured output property's class only when its value is an array

`fromArray()` on a `StructuredOutputModel` used to look up the class of every property that had a value, which asked the autoloaders for built-in type names such as `string`. It now does so only for a value that is an array. A `#[Constrained]` attribute with invalid arguments on a property whose value is not an array no longer makes `fromArray()` throw; building the schema from the class still does.
