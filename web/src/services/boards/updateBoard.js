/* ---------------------------------
 * Função que faz uma requisição e
 * atualiza um board existente.
 * ---------------------------------
 *
 */

import api from "@/services/api";

const updateBoard = async (boardId, payload) => {
  try {
    const response = await api.put("boards/" + boardId, payload);
    const data = response.data;

    if (data.status == 200) {
      return data;
    }

  } catch (error) {
    return {
      status: error.statusCode,
      message: error.message
    };
  }
}

export { updateBoard };
