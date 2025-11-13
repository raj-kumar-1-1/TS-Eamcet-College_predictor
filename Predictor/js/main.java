
public class BacktrackingTemplate {

    // result container (type depends on problem)
    List<List<Integer>> result = new ArrayList<>();

    public List<List<Integer>> solve(int[] nums) {
        Arrays.sort(nums); // optional, useful for pruning / duplicate handling
        backtrack(0, nums, new ArrayList<>());
        return result;
    }

    private void backtrack(int start, int[] nums, List<Integer> path) {
        // 1) decision: often we record the current path as one answer (if applicable)
        result.add(new ArrayList<>(path));

        // 2) choices loop: try all possible choices from 'start' to end
        for (int i = start; i < nums.length; i++) {

            // 3) optional pruning:
            //    if (shouldPrune(i, start, nums)) continue;

            // 4) skip duplicates (if input can have duplicates and you want unique solutions)
            //    if (i > start && nums[i] == nums[i - 1]) continue;

            // 5) make choice
            path.add(nums[i]);

            // 6) recurse with updated state (often i+1 for subsets/permutations choices vary)
            backtrack(i + 1, nums, path);

            // 7) undo choice (backtrack)
            path.remove(path.size() - 1);
        }
    }

    // Optional helper for pruning (example: for sum-limited subsets)
    private boolean shouldPrune(int i, int start, int[] nums) {
        // implement problem-specific pruning
        return false;
    }
}