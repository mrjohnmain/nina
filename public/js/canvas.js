/******/ (function(modules) { // webpackBootstrap
/******/ 	// The module cache
/******/ 	var installedModules = {};
/******/
/******/ 	// The require function
/******/ 	function __webpack_require__(moduleId) {
/******/
/******/ 		// Check if module is in cache
/******/ 		if(installedModules[moduleId]) {
/******/ 			return installedModules[moduleId].exports;
/******/ 		}
/******/ 		// Create a new module (and put it into the cache)
/******/ 		var module = installedModules[moduleId] = {
/******/ 			i: moduleId,
/******/ 			l: false,
/******/ 			exports: {}
/******/ 		};
/******/
/******/ 		// Execute the module function
/******/ 		modules[moduleId].call(module.exports, module, module.exports, __webpack_require__);
/******/
/******/ 		// Flag the module as loaded
/******/ 		module.l = true;
/******/
/******/ 		// Return the exports of the module
/******/ 		return module.exports;
/******/ 	}
/******/
/******/
/******/ 	// expose the modules object (__webpack_modules__)
/******/ 	__webpack_require__.m = modules;
/******/
/******/ 	// expose the module cache
/******/ 	__webpack_require__.c = installedModules;
/******/
/******/ 	// define getter function for harmony exports
/******/ 	__webpack_require__.d = function(exports, name, getter) {
/******/ 		if(!__webpack_require__.o(exports, name)) {
/******/ 			Object.defineProperty(exports, name, { enumerable: true, get: getter });
/******/ 		}
/******/ 	};
/******/
/******/ 	// define __esModule on exports
/******/ 	__webpack_require__.r = function(exports) {
/******/ 		if(typeof Symbol !== 'undefined' && Symbol.toStringTag) {
/******/ 			Object.defineProperty(exports, Symbol.toStringTag, { value: 'Module' });
/******/ 		}
/******/ 		Object.defineProperty(exports, '__esModule', { value: true });
/******/ 	};
/******/
/******/ 	// create a fake namespace object
/******/ 	// mode & 1: value is a module id, require it
/******/ 	// mode & 2: merge all properties of value into the ns
/******/ 	// mode & 4: return value when already ns object
/******/ 	// mode & 8|1: behave like require
/******/ 	__webpack_require__.t = function(value, mode) {
/******/ 		if(mode & 1) value = __webpack_require__(value);
/******/ 		if(mode & 8) return value;
/******/ 		if((mode & 4) && typeof value === 'object' && value && value.__esModule) return value;
/******/ 		var ns = Object.create(null);
/******/ 		__webpack_require__.r(ns);
/******/ 		Object.defineProperty(ns, 'default', { enumerable: true, value: value });
/******/ 		if(mode & 2 && typeof value != 'string') for(var key in value) __webpack_require__.d(ns, key, function(key) { return value[key]; }.bind(null, key));
/******/ 		return ns;
/******/ 	};
/******/
/******/ 	// getDefaultExport function for compatibility with non-harmony modules
/******/ 	__webpack_require__.n = function(module) {
/******/ 		var getter = module && module.__esModule ?
/******/ 			function getDefault() { return module['default']; } :
/******/ 			function getModuleExports() { return module; };
/******/ 		__webpack_require__.d(getter, 'a', getter);
/******/ 		return getter;
/******/ 	};
/******/
/******/ 	// Object.prototype.hasOwnProperty.call
/******/ 	__webpack_require__.o = function(object, property) { return Object.prototype.hasOwnProperty.call(object, property); };
/******/
/******/ 	// __webpack_public_path__
/******/ 	__webpack_require__.p = "/";
/******/
/******/
/******/ 	// Load entry module and return exports
/******/ 	return __webpack_require__(__webpack_require__.s = 3);
/******/ })
/************************************************************************/
/******/ ({

/***/ "./resources/js/canvas.js":
/*!********************************!*\
  !*** ./resources/js/canvas.js ***!
  \********************************/
/*! no static exports found */
/***/ (function(module, exports) {

CanvasRenderingContext2D.prototype.clear = CanvasRenderingContext2D.prototype.clear || function (preserveTransform) {
  if (preserveTransform) {
    this.save();
    this.setTransform(1, 0, 0, 1, 0, 0);
  }

  this.clearRect(0, 0, this.canvas.width, this.canvas.height);

  if (preserveTransform) {
    this.restore();
  }
};

var width,
    height,
    previous_x = 0,
    current_x = 0,
    previous_y = 0,
    current_y = 0,
    is_drawing = false,
    is_moving = false,
    active_layer = false,
    new_shape = true;
var layers = [];

function Layer(data) {
  this.id = data.id;
  this.x = typeof data.x !== 'undefined' ? data.x : 0;
  this.y = typeof data.y !== 'undefined' ? data.y : 0;
  this.name = data.name;
  this.color = data.color;
  this.active = data.active;
  this.canvas = false;
  this.ctx = false;
  this.current_action = 'shape';
  this.current_tool = 'line-free';
  this.existing_shapes = [];
  this.new_shapes = [];
  this.redo_shapes = [];
  this.line_segments = [];
  this.all_line_segments = {};
  this.pixels = [];
  this.all_pixels = {};
  this.original_x = data.x;
  this.original_y = data.y;
  var self = this;

  this.isShape = function () {
    return this.current_action == 'shape';
  };

  this.isText = function () {
    return this.current_action == 'text';
  };

  this.isFreeDraw = function () {
    return this.activity() == 'line-free' || this.activity() == 'erase';
  };

  this.isFill = function () {
    return this.activity() == 'fill';
  };

  this.isMove = function () {
    return this.current_action == 'move';
  };

  this.init = function () {
    var canvas_width = width;
    var canvas_height = height;
    var zoom_ratio = zoomRatio();

    if (zoom_ratio != 1) {
      canvas_width = Math.floor(canvas_width * zoom_ratio);
      canvas_height = Math.floor(canvas_height * zoom_ratio);
    }

    var canvas_element = $('<canvas />').attr('id', 'design-canvas-' + this.id).attr('width', canvas_width).attr('height', canvas_height).attr('data-original-width', width).attr('data-original-height', height).attr('data-id', this.id);
    $('.canvas-base').prepend(canvas_element);
    $('#design-canvas-' + this.id).redraw();
    this.canvas = document.getElementById('design-canvas-' + this.id);
    this.ctx = this.canvas.getContext('2d');
  };

  this.activity = function () {
    if (self.isText()) return 'text';
    if (self.isMove()) return 'move';
    return this.current_tool;
  };

  this.setTool = function (tool) {
    this.current_tool = tool;

    switch (tool) {
      case 'line-free':
      case 'line-straight':
        $('.draw-tool-' + this.id + ' .line-width-container').removeClass('hidden');
        $('.draw-tool-' + this.id + ' .fill-container').addClass('hidden');
        $('.draw-tool-' + this.id + ' .additive-container').removeClass('hidden');
        break;

      case 'circle':
      case 'rectangle':
        $('.draw-tool-' + this.id + ' .line-width-container').removeClass('hidden');
        $('.draw-tool-' + this.id + ' .fill-container').removeClass('hidden');
        $('.draw-tool-' + this.id + ' .additive-container').removeClass('hidden');
        break;

      case 'erase':
        $('.draw-tool-' + this.id + ' .line-width-container').removeClass('hidden');
        $('.draw-tool-' + this.id + ' .fill-container').addClass('hidden');
        $('.draw-tool-' + this.id + ' .additive-container').addClass('hidden');
        break;
    }
  };

  this.undo = function () {
    var with_redo = arguments.length > 0 && arguments[0] !== undefined ? arguments[0] : true;
    var shape = this.new_shapes.pop();

    if (this.new_shapes.length == 0) {
      $('.draw-tool-' + this.id + ' .undo').prop('disabled', true);
    }

    if (with_redo) {
      this.redo_shapes.push(shape);
      $('.draw-tool-' + this.id + ' .redo').prop('disabled', false);
    }

    drawAll();
  };

  this.redo = function () {
    var shape = this.redo_shapes.pop();
    this.new_shapes.push(shape);

    if (this.redo_shapes.length == 0) {
      $('.draw-tool-' + this.id + ' .redo').prop('disabled', true);
    }

    $('.draw-tool-' + this.id + ' .undo').prop('disabled', false);
    drawAll();
  };

  this.currentShapeType = function () {
    switch (this.current_tool) {
      case 'line-free':
      case 'line-straight':
        return 'line';

      default:
        return this.current_tool;
    }
  };

  this.addExistingStitch = function (type, start_x, start_y, end_x, end_y, width) {
    this.existing_shapes.push({
      type: type,
      start_x: start_x,
      start_y: start_y,
      end_x: end_x,
      end_y: end_y,
      width: width,
      fill: true,
      additive: true
    });
  };

  this.addExistingElement = function (data) {
    switch (data['type']) {
      case 'pixel':
        active_layer.addExistingPixel(data);
        break;

      case 'line':
        active_layer.addExistingLine(data);
        break;

      case 'text':
        active_layer.addExistingText(data);
        break;

      default:
        active_layer.addExistingShape(data);
    }
  };

  this.addExistingShape = function (data) {
    this.existing_shapes.push({
      type: data.type,
      start_x: data.start_x,
      start_y: data.start_y,
      end_x: data.end_x,
      end_y: data.end_y,
      width: data.width,
      fill: data.fill,
      additive: data.additive
    });
  };

  this.addExistingPixel = function (data) {
    var shape = {
      type: 'pixel',
      start_x: data.start_x,
      start_y: data.start_y,
      width: data.width,
      fill: true,
      additive: data.additive
    };
    var key = data.start_x + '-' + data.start_y + '-' + data.width + '-' + (data.additive ? 1 : 0);
    this.existing_shapes.push(shape);
    this.all_pixels[key] = shape;
  };

  this.addExistingLine = function (data) {
    var shape = {
      type: 'line',
      start_x: data.start_x,
      start_y: data.start_y,
      end_x: data.end_x,
      end_y: data.end_y,
      width: data.width,
      fill: false,
      additive: data.additive
    };
    var key = data.start_x + '-' + data.start_y + '-' + data.end_x + '-' + data.end_y + '-' + data.width + '-' + (data.additive ? 1 : 0);
    this.existing_shapes.push(shape);
    this.all_line_segments[key] = shape;
  };

  this.addExistingText = function (data) {
    this.existing_shapes.push({
      type: 'text',
      content: data.content,
      start_x: data.start_x,
      start_y: data.start_y,
      font: data.font,
      size: data.size,
      angle: data.angle,
      fill: data.fill ? true : false,
      additive: data.additive ? true : false
    });
  };

  this.drawShape = function (shape) {
    var preview = arguments.length > 1 && arguments[1] !== undefined ? arguments[1] : false;
    this.ctx.beginPath();

    if (shape.additive) {
      this.ctx.globalCompositeOperation = 'source-over';
    } else {
      this.ctx.globalCompositeOperation = 'destination-out';
    }

    var zoom_ratio = zoomRatio();
    var start_x = shape.start_x + this.x;
    var start_y = shape.start_y + this.y;
    var width = shape.width;
    var color = preview ? '#676767' : this.color;

    if (zoom_ratio != 1) {
      start_x = Math.floor(start_x * zoom_ratio);
      start_y = Math.floor(start_y * zoom_ratio);
      width = Math.floor(width * zoom_ratio);
    }

    if (shape.type == 'pixel') {
      start_x = Math.floor(start_x - width / 2);
      start_y = Math.floor(start_y - width / 2);
      this.ctx.fillStyle = color;
      this.ctx.fillRect(start_x, start_y, width, width);
      return;
    }

    var end_x = shape.end_x + this.x;
    var end_y = shape.end_y + this.y;

    if (zoom_ratio != 1) {
      end_x = Math.floor(end_x * zoom_ratio);
      end_y = Math.floor(end_y * zoom_ratio);
    }

    var x_move = end_x - start_x;
    var y_move = end_y - start_y;
    this.ctx.strokeStyle = color;
    this.ctx.lineWidth = width;

    switch (shape.type) {
      case 'circle':
        var radius = Math.sqrt(x_move * x_move + y_move * y_move);
        this.ctx.arc(start_x, start_y, radius, 0, 2 * Math.PI, false);
        break;

      case 'rectangle':
        this.ctx.rect(start_x, start_y, x_move, y_move);
        break;

      case 'line':
      default:
        this.ctx.moveTo(start_x, start_y);
        this.ctx.lineTo(end_x, end_y);
        break;
    }

    if (shape.fill) {
      this.ctx.fillStyle = color;
      this.ctx.fill();
    }

    this.ctx.stroke(); //this.ctx.closePath();
  };

  this.drawFill = function (shape) {
    this.ctx.globalCompositeOperation = 'source-over';
    var start_x = shape.start_x + this.x;
    var start_y = shape.start_y + this.y;
    var zoom_ratio = zoomRatio();

    if (zoom_ratio != 1) {
      start_x = Math.floor(start_x * zoom_ratio);
      start_y = Math.floor(start_y * zoom_ratio);
    }

    color = colorToRGBA(this.color);
    original_color = this.ctx.getImageData(start_x, start_y, 1, 1).data;
    original_color = {
      r: original_color[0],
      g: original_color[1],
      b: original_color[2],
      a: original_color[3]
    };
    x = start_x;
    y = start_y;
    boundary_pixels = this.ctx.getImageData(0, 0, this.canvas.width, this.canvas.height); // first we go up until we find a boundary

    linear_cords = (y * this.canvas.width + x) * 4;
    var done = false;

    while (y >= 0 && !done) {
      var new_linear_cords = ((y - 1) * this.canvas.width + x) * 4;

      if (boundary_pixels.data[new_linear_cords] == original_color.r && boundary_pixels.data[new_linear_cords + 1] == original_color.g && boundary_pixels.data[new_linear_cords + 2] == original_color.b && boundary_pixels.data[new_linear_cords + 3] == original_color.a) {
        y = y - 1;
        linear_cords = new_linear_cords;
      } else {
        done = true;
      }
    } // then we loop around until we get back to the starting point


    var path = [{
      x: x,
      y: y
    }];
    var first_iteration = true;
    var iteration_count = 0;
    var orientation = 1; // 0:^, 1:<-, 2:v, 3:->

    while (!(path[path.length - 1].x == path[0].x && path[path.length - 1].y == path[0].y) || first_iteration) {
      iteration_count++;
      first_iteration = false;
      var got_it = false;

      if (path.length >= 2) {
        if (path[path.length - 1].y - path[path.length - 2].y < 0) {
          orientation = 0;
        } else if (path[path.length - 1].x - path[path.length - 2].x < 0) {
          orientation = 1;
        } else if (path[path.length - 1].y - path[path.length - 2].y > 0) {
          orientation = 2;
        } else if (path[path.length - 1].x - path[path.length - 2].x > 0) {
          orientation = 3;
        } else {}
      }

      for (var look_at = 0; !got_it && look_at <= 3; look_at++) {
        var both = (orientation + look_at) % 4;

        if (both == 0) {
          // we try right
          if (!got_it && x + 1 < this.canvas.width) {
            linear_cords = (y * this.canvas.width + (x + 1)) * 4;

            if (boundary_pixels.data[linear_cords] == original_color.r && boundary_pixels.data[linear_cords + 1] == original_color.g && boundary_pixels.data[linear_cords + 2] == original_color.b && boundary_pixels.data[linear_cords + 3] == original_color.a) {
              got_it = true;
              x = x + 1;
            }
          }
        } else if (both == 1) {
          // we try up
          if (!got_it && y - 1 >= 0) {
            linear_cords = ((y - 1) * this.canvas.width + x) * 4;

            if (boundary_pixels.data[linear_cords] == original_color.r && boundary_pixels.data[linear_cords + 1] == original_color.g && boundary_pixels.data[linear_cords + 2] == original_color.b && boundary_pixels.data[linear_cords + 3] == original_color.a) {
              got_it = true;
              y = y - 1;
            }
          }
        } else if (both == 2) {
          // we try left
          if (!got_it && x - 1 >= 0) {
            linear_cords = (y * this.canvas.width + (x - 1)) * 4;

            if (boundary_pixels.data[linear_cords] == original_color.r && boundary_pixels.data[linear_cords + 1] == original_color.g && boundary_pixels.data[linear_cords + 2] == original_color.b && boundary_pixels.data[linear_cords + 3] == original_color.a) {
              got_it = true;
              x = x - 1;
            }
          }
        } else if (both == 3) {
          // we try down
          if (!got_it && y + 1 < this.canvas.height) {
            linear_cords = ((y + 1) * this.canvas.width + x) * 4;

            if (boundary_pixels.data[linear_cords] == original_color.r && boundary_pixels.data[linear_cords + 1] == original_color.g && boundary_pixels.data[linear_cords + 2] == original_color.b && boundary_pixels.data[linear_cords + 3] == original_color.a) {
              got_it = true;
              y = y + 1;
            }
          }
        }
      }

      if (got_it) {
        path.push({
          x: x,
          y: y
        });
      }
    }

    self.drawQuadraticCurve(path, color);
  };

  this.drawQuadraticCurve = function (path, color) {
    color = "rgba( " + color.r + "," + color.g + "," + color.b + "," + color.a + ")";
    this.ctx.strokeStyle = color;
    this.ctx.fillStyle = color;
    this.ctx.lineWidth = 1;
    this.ctx.lineJoin = "round";
    this.ctx.lineCap = "round";

    if (path.length > 0) {
      // just in case
      if (path.length < 3) {
        var b = path[0];
        this.ctx.beginPath();
        this.ctx.arc(b.x, b.y, ctx.lineWidth / 2, 0, Math.PI * 2, !0);
        this.ctx.fill(); //this.ctx.closePath();
        //return ;
      } else {
        this.ctx.beginPath();
        this.ctx.moveTo(path[0].x, path[0].y);

        for (var i = 1; i < path.length - 2; i++) {
          var c = (path[i].x + path[i + 1].x) / 2;
          var d = (path[i].y + path[i + 1].y) / 2;
          this.ctx.quadraticCurveTo(path[i].x, path[i].y, c, d);
        } // the last 2 points are special


        this.ctx.quadraticCurveTo(path[i].x, path[i].y, path[i + 1].x, path[i + 1].y);
        this.ctx.stroke();
      }
    }

    if (color !== false) {
      this.ctx.fill();
    }
  };

  this.drawText = function (text) {
    var preview = arguments.length > 1 && arguments[1] !== undefined ? arguments[1] : false;
    this.ctx.beginPath();

    if (text.additive) {
      this.ctx.globalCompositeOperation = 'source-over';
    } else {
      this.ctx.globalCompositeOperation = 'destination-out';
    }

    var zoom_ratio = zoomRatio();
    var start_x = text.start_x + this.x;
    var start_y = text.start_y + this.y;
    var size = text.size;

    if (zoom_ratio != 1) {
      start_x = Math.floor(start_x * zoom_ratio);
      start_y = Math.floor(start_y * zoom_ratio);
      size = Math.floor(size * zoom_ratio);
    }

    this.ctx.save();
    this.ctx.translate(start_x, start_y);
    this.ctx.rotate(text.angle * (Math.PI / 180));
    var metrics = this.ctx.measureText(text.content);
    this.ctx.font = size + 'px ' + text.font;
    this.ctx.textAlign = "center";
    this.ctx.textBaseline = 'middle';
    var color = preview ? '#aaaaaa' : this.color;

    if (text.fill) {
      this.ctx.fillStyle = color;
      this.ctx.fillText(text.content, 0, 0);
    } else {
      this.ctx.strokeStyle = color;
      this.ctx.strokeText(text.content, 0, 0);
    }

    this.ctx.restore();
  };

  this.drawElement = function (element) {
    var preview = arguments.length > 1 && arguments[1] !== undefined ? arguments[1] : false;

    switch (element.type) {
      case 'text':
        self.drawText(element, preview);
        break;

      case 'fill':
        self.drawFill(element, preview);
        break;

      default:
        self.drawShape(element, preview);
    }
  };

  this.addShape = function (type, start_x, start_y, end_x, end_y, width) {
    var fill = arguments.length > 6 && arguments[6] !== undefined ? arguments[6] : false;
    var additive = arguments.length > 7 && arguments[7] !== undefined ? arguments[7] : true;
    var preview = arguments.length > 8 && arguments[8] !== undefined ? arguments[8] : false;
    var shape = {
      type: type,
      start_x: start_x - this.x,
      start_y: start_y - this.y,
      end_x: end_x - this.x,
      end_y: end_y - this.y,
      width: width,
      fill: fill,
      additive: additive
    };
    this.new_shapes.push(shape);
    self.drawShape(shape, preview);
  };

  this.addFill = function (start_x, start_y) {
    var shape = {
      type: 'fill',
      start_x: start_x - this.x,
      start_y: start_y - this.y
    };
    this.new_shapes.push(shape);
    self.drawFill(shape);
  };

  this.addText = function (content, start_x, start_y, font, size, angle) {
    var fill = arguments.length > 6 && arguments[6] !== undefined ? arguments[6] : false;
    var additive = arguments.length > 7 && arguments[7] !== undefined ? arguments[7] : false;
    var preview = arguments.length > 8 && arguments[8] !== undefined ? arguments[8] : false;
    var shape = {
      type: 'text',
      content: content,
      start_x: start_x - this.x,
      start_y: start_y - this.y,
      font: font,
      size: size,
      angle: angle,
      fill: fill,
      additive: additive
    };
    this.new_shapes.push(shape);
    self.drawText(shape, preview);
  };

  this.addPixel = function (x, y, width) {
    var additive = arguments.length > 3 && arguments[3] !== undefined ? arguments[3] : false;
    var preview = arguments.length > 4 && arguments[4] !== undefined ? arguments[4] : false;
    x -= this.x;
    y -= this.y;
    var key = x + '-' + y + '-' + width + '-' + (additive ? 1 : 0);

    if (!this.all_pixels[key]) {
      var shape = {
        type: 'pixel',
        start_x: x,
        start_y: y,
        width: width,
        fill: true,
        additive: additive
      };
      this.pixels.push(shape);
      this.all_pixels[key] = shape;
      self.drawShape(shape, preview);
    }
  };

  this.addLineSegment = function (start_x, start_y, end_x, end_y, width) {
    var additive = arguments.length > 5 && arguments[5] !== undefined ? arguments[5] : false;
    var preview = arguments.length > 6 && arguments[6] !== undefined ? arguments[6] : false;
    start_x -= this.x;
    start_y -= this.y;
    end_x -= this.x;
    end_y -= this.y;
    var key = start_x + '-' + start_y + '-' + end_x + '-' + end_y + '-' + width + '-' + (additive ? 1 : 0);

    if (!this.all_line_segments[key]) {
      var shape = {
        type: 'line',
        start_x: start_x,
        start_y: start_y,
        end_x: end_x,
        end_y: end_y,
        width: width,
        fill: false,
        additive: additive
      };
      this.line_segments.push(shape);
      this.all_line_segments[key] = shape;
      self.drawShape(shape, preview);
    }
  };

  this.triggerShape = function () {
    var preview = arguments.length > 0 && arguments[0] !== undefined ? arguments[0] : false;
    var width = $('.draw-tool-' + this.id + ' .line-width').val();

    if (self.isFreeDraw()) {
      if (Math.abs(current_x - previous_x) <= width / 2 && Math.abs(current_y - previous_y) <= width / 2) {
        self.addPixel(current_x, current_y, width, $('.draw-tool-' + this.id + ' .shape-additive').is(':checked') && this.current_tool != 'erase', preview);
      } else {
        self.addLineSegment(previous_x, previous_y, current_x, current_y, width, $('.draw-tool-' + this.id + ' .shape-additive').is(':checked') && this.current_tool != 'erase', preview);
      }
    } else {
      self.addShape(this.currentShapeType(), previous_x, previous_y, current_x, current_y, width, $('.draw-tool-' + this.id + ' .shape-fill').is(':checked'), $('.draw-tool-' + this.id + ' .shape-additive').is(':checked'), preview);
    }
  };

  this.triggerText = function () {
    var preview = arguments.length > 0 && arguments[0] !== undefined ? arguments[0] : false;
    self.addText($('.draw-tool-' + this.id + ' .text-content').val(), current_x, current_y, $('.draw-tool-' + this.id + ' .text-font-family').val(), $('.draw-tool-' + this.id + ' .text-font-size').val(), $('.draw-tool-' + this.id + ' .text-angle').val(), $('.draw-tool-' + this.id + ' .text-fill').is(':checked'), $('.draw-tool-' + this.id + ' .text-additive').is(':checked'), preview);
  };

  this.fixNewShapes = function () {
    this.existing_shapes = this.existing_shapes.concat(this.new_shapes);
    this.new_shapes = [];
    this.redo_shapes = [];
    this.pixels = [];
    this.line_segments = [];
    $('.draw-tool-' + this.id + ' .undo').prop('disabled', true);
    $('.draw-tool-' + this.id + ' .redo').prop('disabled', true);
  };

  this.drawScale = function () {
    var zoom_ratio = zoomRatio();
    var color = $('.design-options .dark').is(':checked') ? '#ffffff' : '#000000';
    this.ctx.strokeStyle = color;
    this.ctx.fillStyle = color;
    this.ctx.lineWidth = 1;
    var minor_spacing = Math.floor(20 * zoom_ratio);
    var major_spacing = minor_spacing * 2;
    var font_size = Math.floor(8 + 2 * zoom_ratio);
    var minor_step = 0;

    for (var x = 0; x < this.canvas.width; x += minor_spacing) {
      this.ctx.beginPath();
      var length = minor_step % 20 == 0 ? 10 : 5;
      this.ctx.moveTo(x, 0);
      this.ctx.lineTo(x, length);
      this.ctx.stroke();
      this.ctx.moveTo(x, this.canvas.height - length);
      this.ctx.lineTo(x, this.canvas.height);
      this.ctx.stroke();

      if (x > 0 && zoom_ratio >= 1 && minor_step % 20 == 0) {
        this.ctx.beginPath();
        this.ctx.font = font_size + 'px Arial-Regular';
        this.ctx.textAlign = "center";
        this.ctx.textBaseline = 'middle';
        this.ctx.save();
        this.ctx.translate(x, length + 10);
        this.ctx.fillText(minor_step * 2, 0, 0);
        this.ctx.restore();
        this.ctx.save();
        this.ctx.translate(x, this.canvas.height - (length + 10));
        this.ctx.fillText(minor_step * 2, 0, 0);
        this.ctx.restore();
      }

      minor_step += 10;
    }

    var minor_step = 0;

    for (var y = 0; y < this.canvas.height; y += minor_spacing) {
      this.ctx.beginPath();
      var length = minor_step % 20 == 0 ? 10 : 5;
      this.ctx.moveTo(0, y);
      this.ctx.lineTo(length, y);
      this.ctx.stroke();
      this.ctx.moveTo(this.canvas.width - length, y);
      this.ctx.lineTo(this.canvas.width, y);
      this.ctx.stroke();

      if (y > 0 && zoom_ratio >= 1 && minor_step % 20 == 0) {
        this.ctx.beginPath();
        this.ctx.font = font_size + 'px Arial-Regular';
        this.ctx.textAlign = "center";
        this.ctx.textBaseline = 'middle';
        this.ctx.save();
        this.ctx.translate(length + 10, y);
        this.ctx.fillText(minor_step * 2, 0, 0);
        this.ctx.restore();
        this.ctx.save();
        this.ctx.translate(this.canvas.width - (length + 10), y);
        this.ctx.fillText(minor_step * 2, 0, 0);
        this.ctx.restore();
      }

      minor_step += 10;
    }
  };

  this.move = function (previous_x, previous_y, current_x, current_y) {
    this.x = this.original_x + (current_x - previous_x);
    this.y = this.original_y + (current_y - previous_y);
    $('.draw-tool-' + this.id + ' .move-x-value').html(this.x);
    $('.draw-tool-' + this.id + ' .move-y-value').html(this.y);
    $('.draw-tool-' + this.id + ' .layer-options .x').val(this.x);
    $('.draw-tool-' + this.id + ' .layer-options .y').val(this.y);
  };

  this.commitMove = function () {
    this.original_x = this.x;
    this.original_y = this.y;
  };

  this.resetMove = function () {
    this.original_x = 0;
    this.original_y = 0;
    this.x = 0;
    this.y = 0;
    this.clear();
    this.draw();
    $('.draw-tool-' + this.id + ' .move-x-value').html(this.x);
    $('.draw-tool-' + this.id + ' .move-y-value').html(this.y);
    $('.draw-tool-' + this.id + ' .layer-options .x').val(this.x);
    $('.draw-tool-' + this.id + ' .layer-options .y').val(this.y);
  };

  this.topPosition = function () {
    return this.canvas.getBoundingClientRect().top;
  };

  this.leftPosition = function () {
    return this.canvas.getBoundingClientRect().left;
  };

  this.setColor = function (color) {
    this.color = color;
    self.draw();
  };

  this.newShapeData = function () {
    return {
      id: this.id,
      x: this.x,
      y: this.y,
      shapes: this.new_shapes
    };
  };

  this.clear = function () {
    var zoom_ratio = zoomRatio();
    this.canvas.width = Math.floor(parseInt($('#design-canvas-' + this.id).data('original-width')) * zoom_ratio);
    this.canvas.height = Math.floor(parseInt($('#design-canvas-' + this.id).data('original-height')) * zoom_ratio);
    this.ctx.clearRect(0, 0, this.canvas.width, this.canvas.height);
  };

  this.draw = function () {
    if (this.active) {
      self.drawScale();
      $.each(this.existing_shapes, function (shape_index, shape) {
        self.drawElement(shape);
      });
      $.each(this.new_shapes, function (shape_index, shape) {
        if ($.isPlainObject(shape)) {
          self.drawElement(shape);
        } else {
          $.each(shape, function (line_shape_index, line_shape) {
            self.drawShape(line_shape);
          });
        }
      });
    }
  };

  this.render = function () {
    $.getJSON('/design/' + id + '/layer/' + this.id + '/data', function (response) {
      self.clear();
      self.existing_shapes.length = 0;
      self.new_shapes.length = 0;
      self.redo_shapes.length = 0;
      self.line_segments.length = 0;
      self.pixels.length = 0;
      var previous_stitch = false;
      $.each(response.stitches, function (index, stitch) {
        if (index == 0 || stitch.type == 'JUMP') {
          previous_stitch = stitch;
        } else {
          self.addExistingStitch('line', previous_stitch.x, previous_stitch.y, stitch.x, stitch.y, 1);
          previous_stitch = stitch;
        }
      });
      $.each(response.shapes, function (index, shape) {
        self.addExistingElement(shape);
      });
      self.draw();
    });
  };
}

$().ready(function () {
  $('.layer-list').on('click', '.set-active-layer', function () {
    if (active_layer && active_layer.id == $(this).data('id')) {
      resetActiveLayer();
    } else {
      setActiveLayer($(this).data('id'));
    }
  });
  $('.layer-list').on('change', '.layer-color', function () {
    setLayerColor($(this).data('id'), $(this).val());
  });
  $('.layer-list').on('change', '.layer-active', function () {
    setLayerActive($(this).data('id'), $(this).is(':checked'));
  });
  $('.layer-list').sortable({
    update: function update(event, ui) {
      var data = $(this).sortable('serialize');
      $.ajax({
        data: data,
        type: 'POST',
        url: $(this).data('url'),
        success: function success() {
          reorderLayers();
        }
      });
    }
  });
  $('.design-options').on('submit', '.design-update-with-data', function () {
    data = {
      name: $(this).find('.name').val(),
      content: $(this).find('.content').val(),
      share: $(this).find('.share').is(':checked') ? 1 : 0,
      layers: extractNewShapeData()
    };

    if (hasNewShapeData()) {
      disableExport();
    }

    $.ajax({
      type: 'PUT',
      url: $(this).attr('action'),
      data: data,
      success: function success(response, text_response, xhr) {
        if (xhr.status == 200 || response.success) {
          successNoticePopup(response.message);
          fixNewShapeData();
        } else {
          errorResponse(response);
        }
      }
    });
    return false;
  });
  $('.design-options').on('click', '.layer-add', function () {
    $.post($(this).attr('href'), [], function (response) {
      addLayer(response.data);
    });
    return false;
  });
  $('.design-options').on('click', '.layer-delete', function () {
    deleteConfirmation($(this).attr('href'), 'Are you sure you wish to delete this layer?', function () {
      deleteLayer(active_layer.id);
    });
    return false;
  });
  $('.design-update').on('submit', function () {
    var form = $(this);
    confirmCallback('Are you sure you wish to change the canvas proportions?', function () {
      $('.export-trigger').prop('disabled', true);
      waitingNoticePopup('Updating canvas');
      $.ajax({
        type: 'PUT',
        url: form.attr('action'),
        data: form.serialize(),
        success: function success(data) {
          location.reload();
        }
      });
    });
    return false;
  });
  $('.design-options').on('change', '.form-editor-live-entry .live', function () {
    var form = $(this).parents('form');
    $.ajax({
      type: 'PUT',
      url: form.attr('action'),
      data: form.serialize(),
      success: function success(data) {
        drawAll();
      }
    });
  });
  $('.design-options').on('change', '.dynamic-control .live', function () {
    drawAll();
  });
  $('.design-options').on('change', '.layer-edit', function () {
    var target = $(this).data('href');

    if ($(this).is(':checked')) {
      setActiveLayer($(this).data('id'), $(this).is(':checked'));
      active_layer.setTool($('.draw-tool .shape-type').val());
      $(target).collapse('show');
      $('.design-options .layer-edit:checked').not($(this)).bootstrapToggle('off');
    } else {
      $(target).collapse('hide');
    }
  });
  $('.range-container').on('input', 'input[type=range]', function () {
    $(this).parents('.range-container').find('.range-value').html($(this).val());
  });
  /*
   * Constrain canvas proportion
   */

  $('.design-update').on('change', '.canvas-height', function () {
    if ($('.design-update .proportions').is(':checked')) {
      var proportion = $(this).val() / parseInt($(this).data('val'));
      var new_width = Math.ceil($('.design-update .canvas-width').val() * proportion);
      $('.canvas-width-container .canvas-width').val(new_width);
      $('.canvas-width-container .canvas-width').data('val', new_width);
      $('.canvas-width-container .range-value').html(new_width);
    }

    $(this).data('val', $(this).val());
  });
  /*
   * Constrain canvas proportion
   */

  $('.design-update').on('change', '.canvas-width', function () {
    if ($('.design-update .proportions').is(':checked')) {
      var proportion = $(this).val() / parseInt($(this).data('val'));
      var new_width = Math.ceil($('.design-update .canvas-height').val() * proportion);
      $('.canvas-height-container .canvas-height').val(new_width);
      $('.canvas-height-container .canvas-height').data('val', new_width);
      $('.canvas-height-container .range-value').html(new_width);
    }

    $(this).data('val', $(this).val());
  });
  $('#remote-modal').on('show.bs.modal', function (e) {
    var trigger = $(e.relatedTarget);
    $(this).find('.modal-content').load(trigger.attr('href'));
  });
  $('.design-options').on('click', '.draw-tool .draw-action', function () {
    active_layer.current_action = $(this).data('action');
    is_moving = false;
    $('.draw-tool .layer-move').bootstrapToggle('off');
  });
  $('.design-options').on('click', '.draw-tool .undo', function () {
    active_layer.undo();
    return false;
  });
  $('.design-options').on('click', '.draw-tool .redo', function () {
    active_layer.redo();
    return false;
  });
  $('.design-options').on('change', '.draw-tool .shape-type', function () {
    active_layer.setTool($(this).val());
    return true;
  });
  $('.design-options').on('change', '.draw-tool .layer-move', function () {
    is_moving = $(this).is(':checked');
  });
  $('.design-options').on('change', '.draw-tool .join-shapes', function () {
    if ($(this).is(':checked')) {
      $('.join-shapes-container').removeClass('hidden');
    } else {
      $('.join-shapes-container').addClass('hidden');
    }
  });
  $('.design-options').on('click', '.draw-tool .layer-move-reset', function () {
    confirmCallback('Are you sure you wish to reset this layer\'s position?', function () {
      active_layer.resetMove();
    });
  });
  $('.design-options').on('submit', '.draw-tool .layer-save', function () {
    var form = $(this);
    $.putJSON(form.attr('action'), form.serialize(), function (response) {
      saveActiveLayer();
    });
    return false;
  });
  /*
   * Commit
   */

  $('.design-options').on('click', '.design-commit', function () {
    var trigger = $(this);
    confirmCallback('Are you sure you wish to generate stitches for all layers?', function () {
      var data = {
        layers: extractNewShapeData()
      };
      $.ajax({
        type: 'PUT',
        url: trigger.data('save-url'),
        data: data,
        success: function success(response, text_response, xhr) {
          if (xhr.status == 200 || response.success) {
            fixNewShapeData();
            $.getJSON(trigger.attr('href'), function (response) {
              waitingNoticePopup('Stitches are being generated');
              watchCommit();
            });
          } else {
            errorResponse(response);
          }
        }
      });
    });
    return false;
  });
  /*
   * Trim
   */

  $('.design-options').on('click', '.design-trim', function () {
    var trigger = $(this);
    confirmCallback('Are you sure you wish to trim this design?', function () {
      disableExport();
      waitingNoticePopup('Trim in progress');
      $.getJSON(trigger.attr('href'), function (response) {
        successNoticePopup(response.message);
        render();
      });
    });
    return false;
  });
  /*
   * Copy
   */

  $('.design-options').on('click', '.design-copy', function () {
    confirmRedirect('Are you sure you wish to create a copy of this design?', $(this).attr('href'));
    return false;
  });
  /*
   * Generate preview
   */

  $(document).on('click', '.preview-generate', function () {
    $.getJSON($(this).attr('href'), function (response) {
      $('.preview-image-container').empty();
      $('.preview-image-container').append($('<img />').attr('src', response.data.url).attr('title', response.data.title).addClass('design-preview'));
    });
    return false;
  });
  /*
   * Export
   */

  $('.design-options').on('submit', '.design-export', function () {
    if (!$(this).find('.format').val()) {
      errorNoticePopup('Please select a format');
      return false;
    }

    return true;
  });
  /*
   * Set featured
   */

  $('.design-options').on('change', '.set-featured', function () {
    $.getJSON($(this).data('url'), function (response) {
      successNoticePopup(response.message);
    });
    return false;
  }); //Easy function to collapse other editors when new one opened

  $('.editor').on('show.bs.collapse', function () {
    $('.editor').not($(this)).collapse('hide');
  });
  loadEditor();
  autosize($('textarea'));
});

function triggerAction(action, e) {
  if (!active_layer) return;
  var top_position = e.clientY - active_layer.topPosition();
  var left_position = e.clientX - active_layer.leftPosition();
  var zoom_ratio = zoomRatio();

  if (zoom_ratio != 1) {
    top_position = Math.floor(top_position / zoom_ratio);
    left_position = Math.floor(left_position / zoom_ratio);
  }

  switch (action) {
    case 'down':
      current_x = left_position;
      current_y = top_position;
      previous_x = current_x;
      previous_y = current_y;
      is_drawing = true;
      new_shape = true;
      over_canvas = true;
      break;

    case 'up':
      if (is_moving) {
        active_layer.commitMove();
      } else {
        if (is_drawing) {
          if (active_layer.isFreeDraw()) {
            active_layer.new_shapes.push(active_layer.line_segments.slice(0));
            active_layer.line_segments = [];
            active_layer.new_shapes.push(active_layer.pixels.slice(0));
            active_layer.pixels = [];
          } else if (active_layer.isText()) {
            if (!new_shape) active_layer.undo(false);
            active_layer.triggerText();
          } else if (active_layer.isFill()) {
            active_layer.addFill(current_x, current_y);
          }

          $('.draw-tool-' + active_layer.id + ' .undo').prop('disabled', false);
          active_layer.redo_shapes = [];
          $('.draw-tool-' + active_layer.id + ' .redo').prop('disabled', true);
        }
      }

      is_drawing = false;
      break;

    case 'in':
      over_canvas = true;
      break;

    case 'out':
      over_canvas = false;

      if (active_layer.isText()) {
        if (!new_shape) active_layer.undo(false);
      }

      break;

    case 'move':
      if (over_canvas && !active_layer.isFill()) {
        if (is_drawing) {
          if (is_moving) {
            current_x = left_position;
            current_y = top_position;
            active_layer.move(previous_x, previous_y, current_x, current_y);
            drawAll();
          } else {
            if (active_layer.isFreeDraw()) {
              previous_x = current_x;
              previous_y = current_y;
            }

            current_x = left_position;
            current_y = top_position;
            if (!active_layer.isFreeDraw() && !new_shape) active_layer.undo(false);
            new_shape = false;

            if (active_layer.isShape()) {
              active_layer.triggerShape();
            } else {
              active_layer.triggerText();
            }
          }
        } else if (active_layer.isText()) {
          current_x = left_position;
          current_y = top_position;
          if (!new_shape) active_layer.undo(false);
          active_layer.triggerText(true);
          new_shape = false;
        }
      }

      break;
  }
}

function watchCommit() {
  $('.preview-trigger').prop('disabled', true);
  $('.render-container').removeClass('hidden');
  setTimeout(function () {
    $.getJSON('/design/' + id + '/rendering', function (rendering) {
      if (!rendering) {
        $('.preview-trigger').removeClass('hidden');
        $('.preview-trigger').prop('disabled', false);
        $('.render-container').addClass('hidden');
        enableExport();
        successNoticePopup('Stitches Generated');
        return;
      }

      watchCommit();
    });
  }, 2500);
}

function disableExport() {
  $('.export-trigger').prop('disabled', true);
}

function enableExport() {
  $('.export-trigger').prop('disabled', false);
}

function loadEditor() {
  if ($('.canvas-container').hasClass('editable')) {
    $(document).on('mousemove', 'canvas', function (e) {
      triggerAction('move', e);
    });
    $(document).on('mousedown', 'canvas', function (e) {
      triggerAction('down', e);
    });
    $(document).on('mouseup', 'canvas', function (e) {
      triggerAction('up', e);
    });
    $(document).on('mouseover', 'canvas', function (e) {
      triggerAction('in', e);
    });
    $(document).on('mouseout', 'canvas', function (e) {
      triggerAction('out', e);
    });
  }

  render();
}

function render() {
  $.getJSON('/design/' + id + '/data', function (response) {
    width = response.width;
    height = response.height;
    zoom = response.zoom;

    if (response.dark) {
      $('.canvas-container').addClass('dark');
    } else {
      $('.canvas-container').removeClass('dark');
    }

    $('.canvas-base canvas').remove();
    $.each(response.layers, function (index, layer) {
      initLayer(layer);
      var previous_stitch = false;
      $.each(layer.stitches, function (index, stitch) {
        if (index == 0 || stitch.type == 'JUMP') {
          previous_stitch = stitch;
        } else {
          active_layer.addExistingStitch('line', previous_stitch.x, previous_stitch.y, stitch.x, stitch.y, 1);
          previous_stitch = stitch;
        }
      });
      $.each(layer.shapes, function (index, shape) {
        active_layer.addExistingElement(shape);
      });
    });
    reorderLayers();
    drawAll();
    resetActiveLayer();
  });
}

function saveActiveLayer() {
  $.postJSON('/design/' + id + '/layer/' + active_layer.id + '/save-shapes', active_layer.newShapeData(), function (response) {
    if (response.success) {
      successNoticePopup(response.message);
      active_layer.fixNewShapes();
    } else {
      errorResponse(response);
    }
  });
}

function addLayer(data) {
  $.get('/design/' + data.design_id + '/layer/' + data.id + '/edit', function (response) {
    $('.layer-list').prepend(response);
    initLayer(data);
    reorderLayers();
  });
}

function findLayer(id) {
  return layers.find(function (element) {
    return element.id == id;
  });
}

function deleteLayer(id) {
  if (layer = findLayer(id)) {
    $('.layer-edit-' + id).detach();
    $('.design-canvas-' + id).detach();
    resetActiveLayer();
    drawAll();
  }
}

function initLayer(data) {
  layer = new Layer(data);
  layer.init();
  layers.unshift(layer);
  $('input[type=checkbox][data-toggle=toggle]').bootstrapToggle();
  setActiveLayer(data.id);
}

function reorderLayers() {
  $.each($('.layer-list > li'), function (index, layer_list_element) {
    var id = $(layer_list_element).data('id');
    $('#design-canvas-' + id).css('z-index', 1000 - index);
  });
}

function setActiveLayer(id) {
  active_layer = findLayer(id);
}

function setLayerColor(id, color) {
  if (layer = findLayer(id)) {
    layer.setColor(color);
  }
}

function setLayerActive(id, active) {
  if (layer = findLayer(id)) {
    layer.active = active;
  }
}

window.getActiveLayer = function getActiveLayer() {
  return active_layer;
};

window.resetActiveLayer = function resetActiveLayer() {
  active_layer = false;
};

window.extractNewShapeData = function extractNewShapeData() {
  return layers.map(function (layer) {
    return {
      id: layer.id,
      x: layer.x,
      y: layer.y,
      shapes: layer.new_shapes
    };
  });
};

window.hasNewShapeData = function hasNewShapeData() {
  for (var i = 0; i < layers.length; i++) {
    if (layers[i].new_shapes.length) return true;
  }

  return false;
};

window.fixNewShapeData = function fixNewShapeData() {
  $.each(layers, function (index, layer) {
    layer.fixNewShapes();
  });
};

window.drawAll = function drawAll() {
  if ($('.design-options .dark').is(':checked')) {
    $('.canvas-container').addClass('dark');
  } else {
    $('.canvas-container').removeClass('dark');
  }

  $.each(layers, function (layer_index, layer) {
    layer.clear();
    layer.draw();
  });
};

window.zoomRatio = function zoomRatio() {
  var zoom = 100;
  if ($('.design-options .zoom').val()) zoom = $('.design-options .zoom').val();
  return zoom / 100;
}; // adapted from https://stackoverflow.com/questions/5623838/rgb-to-hex-and-hex-to-rgb


function colorToRGBA(color) {
  if (color[0] == "#") {
    // hex notation
    color = color.replace("#", "");
    var bigint = parseInt(color, 16);
    var r = bigint >> 16 & 255;
    var g = bigint >> 8 & 255;
    var b = bigint & 255;
    return {
      r: r,
      g: g,
      b: b,
      a: 255
    };
  } else if (color.indexOf("rgba(") == 0) {
    // already in rgba notation
    color = color.replace("rgba(", "").replace(" ", "").replace(")", "").split(",");
    return {
      r: color[0],
      g: color[1],
      b: color[2],
      a: color[3] * 255
    };
  } else {
    console.error("warning: can't convert color to rgba: " + color);
    return {
      r: 0,
      g: 0,
      b: 0,
      a: 0
    };
  }
}

/***/ }),

/***/ 3:
/*!**************************************!*\
  !*** multi ./resources/js/canvas.js ***!
  \**************************************/
/*! no static exports found */
/***/ (function(module, exports, __webpack_require__) {

module.exports = __webpack_require__(/*! /Users/john/websites/madewithcare/resources/js/canvas.js */"./resources/js/canvas.js");


/***/ })

/******/ });